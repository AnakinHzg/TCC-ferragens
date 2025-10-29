@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-success">
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="card-title mb-4">Pedido Enviado com Sucesso!</h2>
                    <p class="card-text mb-4">
                        Obrigado por comprar na EntreFerragens. Seu pedido foi recebido e está sendo processado.
                    </p>
                    <div class="text-muted mb-4">
                        Você receberá um e-mail com os detalhes do seu pedido.
                    </div>
                    <div class="d-grid gap-2 col-md-6 mx-auto">
                        <a href="{{ route('products.index') }}" class="btn btn-primary mb-2">
                            <i class="bi bi-shop"></i> Continuar Comprando
                        </a>
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-list-ul"></i> Ver Meus Pedidos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection