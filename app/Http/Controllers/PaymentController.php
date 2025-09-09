<?php

namespace App\Http\Controllers;

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;
use App\Models\Pedido;

class PaymentController extends Controller
{
    public function checkout($pedidoId){
        $pedido = Pedido::with('detalles.producto')->findOrFail($pedidoId);

        //configuracion de credenciales
        MercadoPagoConfig::setAccessToken(config('services.mercadopago.token'));

        //crear el cliente preference
        $client = new PreferenceClient();

        //mapear item del pedido
        $items = [];
        foreach($pedido-> detalles as $detalle){
            $items[] = [
                'title' => $detalle->producto->nombre,
                'quantity' => $detalle->cantidad,
                'unit_price' => (float)$detalle->precio,
                'currency_id' => "ARS",
            ];
        }
        //Crear la preference
        $preference = $client->create([
            'items' => $items,
            'back_urls' => [
                'success' => route('payment.success', $pedido->id),
                'failure' => route('payment.failure', $pedido->id),
                'pending' => route('payment.pending', $pedido->id)
            ],
            //'auto_return' => 'approved',(solo utilizarlo en prduccion)
        ]);
        return view('payment.checkout', compact('pedido', 'preference'));
    }

    public function success($pedidoId, $request){
        $pedido = Pedido::findOrFail($pedidoId);
        $pedido->estado = 'pagado';
        $pedido->mp_payment_id = $request->query('payment_id');
        $pedido->mp_status = $request->query('status');
        $pedido->save();

        return redirect()->route('carrito.mostrar')
        ->with('mensaje', '¡Compra realizada con éxito! Gracias por tu pedido #'.$pedido->id.'.');
    }
        
    public function failure($pedidoId){
        $pedido = Pedido::findOrFail($pedidoId);
        $pedido->estado = 'fallido';
        $pedido->save();

        return redirect()->route('carrito.mostrar')
        ->with('error', 'El pago fue rechazado. Podés intentar nuevamente.');
    }

    public function pending($pedidoId, $request){
        $pedido = Pedido::findOrFail($pedidoId);
        $pedido->estado = 'pendiente_pago';
        $pedido->save();

        return redirect()->route('carrito.mostrar')
        ->with('mensaje', 'Tu pago quedó pendiente de aprobación. Te avisaremos cuando se confirme.');
    }
}
