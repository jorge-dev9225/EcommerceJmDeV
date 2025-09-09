@extends('plantilla.app')

@section('contenido')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            @if($status === 'success')
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="bi bi-check-circle-fill text-success" style="font-size:3rem;"></i>
                        <h4 class="mt-3">¡Pago aprobado! 🎉</h4>
                        <p>Tu pedido #{{ $pedido_id }} fue confirmado correctamente.</p>
                    </div>
                </div>
            @elseif($status === 'failure')
                <div class="card border-danger">
                    <div class="card-body text-center">
                        <i class="bi bi-x-circle-fill text-danger" style="font-size:3rem;"></i>
                        <h4 class="mt-3">Pago rechazado ❌</h4>
                        <p>El pago de tu pedido #{{ $pedido_id }} fue rechazado.  
                           Podés intentarlo nuevamente desde tu perfil.</p>
                    </div>
                </div>
            @elseif($status === 'pending')
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <i class="bi bi-hourglass-split text-warning" style="font-size:3rem;"></i>
                        <h4 class="mt-3">Pago pendiente ⏳</h4>
                        <p>Tu pedido #{{ $pedido_id }} quedó pendiente de aprobación.  
                           Te avisaremos cuando se confirme.</p>
                    </div>
                </div>
            @endif

            <div class="text-center mt-4">
                <a href="{{ route('perfil.pedidos') }}" class="btn btn-primary me-2">
                    <i class="bi bi-bag-fill me-1"></i> Ver mis pedidos
                </a>
                <a href="{{ url('/') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Seguir comprando
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
