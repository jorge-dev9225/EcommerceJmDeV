<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\PedidoDetalle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PedidoController extends Controller
{
    public function index(Request $request){
       
        $texto = $request->input('texto');
        $query = Pedido::with('user', 'detalles.producto')->orderBy('id', 'desc');
        
        //permisos
        if(Auth::user()->can('pedido-list')){
            //puede ver todos los pedidos
        } elseif(Auth::user()->can('pedido-view')){
            //solo puede ver sus pedidos
            $query->where('user_id', Auth::id());
        } else {
            abort(403, 'No tienes permisos para ver pedidos.');
        }
    
        //busqueda por nombre del usuario
        if(!empty($texto)){
            $query->whereHas('user', function ($q) use ($texto) {
                $q->where('name', 'like', "%{$texto}%");
            });
        }
        $registros = $query->paginate(10);
        return view('pedido.index', compact('registros', 'texto'));
    }

    public function realizar(Request $request) {
        $carrito = session()->get('carrito', []);

        if(empty($carrito)){
            return redirect()->back()->with('mensaje', 'No hay productos en el carrito');
        }

        DB::beginTransaction();
        try{
            //calcular el total
            $total = 0;
            foreach($carrito as $item){
                $total += $item['precio'] * $item['cantidad'];
            }

            //creal el pedido
            $pedido = Pedido::create([
                'user_id' => auth()->id(), 'total' => $total, 'estado' => 'pendiente'
            ]);

            //crea los detalle del pedido
            foreach($carrito as $productoId => $item){
                PedidoDetalle::create([
                    'pedido_id' =>$pedido->id, 'producto_id' => $productoId,
                    'cantidad' => $item['cantidad'], 'precio' => $item['precio']
                ]);
            }

            //vaciar el carrito de la sesion
            session()->forget('carrito');
            DB::commit();
            return redirect()->route('payment.checkout', $pedido->id);

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            //return redirect()->back()->with('error', 'Hubo un error al realizar el pedido.');
        }   
    }

    public function cambiarEstado(Request $request, $id){
        $pedido = Pedido::findOrFail($id);
        $estadoNuevo = $request->input('estado');

        //validad que el estado nuevo sea uno permitido
        $estadosPermitidos = ['enviado', 'anulado', 'cancelado'];

        if(!in_array($estadoNuevo, $estadosPermitidos)){
            abort(400, 'El estado no es permitido.');
        }

        //verifica permisos segun el estado
        if(in_array($estadoNuevo, ['enviado', 'anulado'])){
            if(!auth()->user()->can('pedido-anulate')){
                abort(403, 'No tienes permisos para cambiar el estado de los pedidos');
            }
        }

        if($estadoNuevo === 'cancelado') {
            if(!auth()->user()->can('pedido-cancel')){
                abort(403, 'No tienes permisos para Cancear los peidos');
            }
        }

        //cambiar el estado
        $pedido->estado = $estadoNuevo;
        $pedido->save();
        return redirect()->back()->with('mensaje', 'El estado del pedido fue actualizado a "' .  ucfirst($estadoNuevo) . '"');
        
    }   
}
