@extends('layouts.app')

@section('title', 'Meus Pedidos')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Início</a></li>
            <li class="breadcrumb-item active">Meus Pedidos</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Meus Pedidos</h1>

            @if($orders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Número do Pedido</th>
                                <th>Data</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td>
                                    <strong>#{{ $order->order_number }}</strong>
                                </td>
                                <td>
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td>
                                    <span class="price">R$ {{ number_format($order->total, 2, ',', '.') }}</span>
                                </td>
                                <td>
                                    @if($order->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pendente</span>
                                    @elseif($order->status === 'processing')
                                        <span class="badge bg-info">Processando</span>
                                    @elseif($order->status === 'shipped')
                                        <span class="badge bg-primary">Enviado</span>
                                    @elseif($order->status === 'delivered')
                                        <span class="badge bg-success">Entregue</span>
                                    @elseif($order->status === 'cancelled')
                                        <span class="badge bg-danger">Cancelado</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('orders.show', $order->id) }}" 
                                           class="btn btn-outline-primary" 
                                           title="Ver detalhes">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($order->status === 'shipped' || $order->status === 'delivered')
                                            <a href="{{ route('orders.delivery-confirmation', $order->id) }}" 
                                               class="btn btn-outline-success" 
                                               title="Confirmar entrega">
                                                <i class="bi bi-check-circle"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginação -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->links() }}
                </div>
            @else
                <!-- Nenhum pedido -->
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                    <h3 class="mt-3">Nenhum pedido encontrado</h3>
                    <p class="text-muted">Você ainda não fez nenhuma compra.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">
                        <i class="bi bi-shop me-2"></i>Começar a Comprar
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

