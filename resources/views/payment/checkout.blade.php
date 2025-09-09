@extends('plantilla.app')

@section('contenido')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- Banner de aviso -->
            <div class="alert alert-info text-center mb-4">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Estás por realizar el pago de tu pedido #{{ $pedido->id }}
                </h5>
                <p class="mt-2">Total: <strong>${{ number_format($pedido->total, 2) }}</strong></p>
            </div>

            <!-- SDK JS de Mercado Pago -->
            <script src="https://sdk.mercadopago.com/js/v2"></script>
            <div id="wallet_container"></div>

            <script>
                const mp = new MercadoPago("{{ config('services.mercadopago.public_key') }}", {
                    locale: 'es-AR'
                });

                mp.bricks().create("wallet", "wallet_container", {
                    initialization: {
                        preferenceId: "{{ $preference->id }}",
                    },
                });
            </script>

        </div>
    </div>
</div>
@endsection
