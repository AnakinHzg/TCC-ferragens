@extends('layouts.app')

@section('title', 'Confirmação de Entrega')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Sucesso -->
            <div class="text-center mb-5">
                <div class="success-icon mb-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                </div>
                <h1 class="h2 mb-3">Entrega Confirmada com Sucesso!</h1>
                <p class="lead text-muted">
                    Obrigado por confirmar o recebimento do seu pedido. Sua avaliação é muito importante para nós.
                </p>
            </div>

            <!-- Detalhes do pedido entregue -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-check-lg me-2"></i>Pedido Entregue
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Número do Pedido:</strong> #{{ $order->order_number }}</p>
                            <p><strong>Data da Entrega:</strong> {{ now()->format('d/m/Y H:i') }}</p>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-success">Entregue</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Total:</strong> 
                                <span class="price h5">R$ {{ number_format($order->total, 2, ',', '.') }}</span>
                            </p>
                            <p><strong>Data do Pedido:</strong> {{ $order->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Itens entregues -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-box me-2"></i>Itens Entregues
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produto</th>
                                    <th>Preço</th>
                                    <th>Quantidade</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                     alt="{{ $item->product->name }}" 
                                                     class="me-3 rounded" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="me-3 bg-light rounded d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $item->product->name }}</h6>
                                                <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <span class="price">R$ {{ number_format($item->price, 2, ',', '.') }}</span>
                                    </td>
                                    <td class="align-middle">{{ $item->quantity }}</td>
                                    <td class="align-middle">
                                        <strong class="price">R$ {{ number_format($item->price * $item->quantity, 2, ',', '.') }}</strong>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3" class="text-end">Total do Pedido:</th>
                                    <th>
                                        <span class="price h5">R$ {{ number_format($order->total, 2, ',', '.') }}</span>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Endereço de entrega -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-geo-alt me-2"></i>Endereço de Entrega
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $address = json_decode($order->shipping_address, true);
                    @endphp
                    <address class="mb-0">
                        <strong>{{ $address['name'] }}</strong><br>
                        {{ $address['address'] }}<br>
                        {{ $address['city'] }}, {{ $address['state'] }} - {{ $address['zip_code'] }}<br>
                        <i class="bi bi-telephone me-1"></i>{{ $address['phone'] }}
                    </address>
                </div>
            </div>

            <!-- Avaliação do pedido -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-star me-2"></i>Avalie sua Compra
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">Sua avaliação nos ajuda a melhorar continuamente. Avalie os produtos que você recebeu:</p>
                    
                    <div class="row">
                        @foreach($order->items as $item)
                        <div class="col-md-6 mb-4">
                            <div class="border rounded p-3">
                                <h6 class="mb-3">{{ $item->product->name }}</h6>
                                
                                <div class="mb-3">
                                    <label class="form-label">Classificação</label>
                                    <div class="star-rating-input" data-product-id="{{ $item->product->id }}">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star fs-5 me-1" 
                                               style="cursor: pointer; color: #FFD700;" 
                                               data-rating="{{ $i }}"
                                               onclick="setRating(this, {{ $item->product->id }})"></i>
                                        @endfor
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="comment-{{ $item->product->id }}" class="form-label">Comentário (Opcional)</label>
                                    <textarea class="form-control" 
                                              id="comment-{{ $item->product->id }}" 
                                              rows="2" 
                                              placeholder="Compartilhe sua experiência com este produto..."
                                              data-product-id="{{ $item->product->id }}"></textarea>
                                </div>

                                <button class="btn btn-sm btn-primary" 
                                        onclick="submitReview({{ $item->product->id }})">
                                    <i class="bi bi-check me-1"></i>Enviar Avaliação
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Próximos passos -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="bi bi-lightbulb me-2"></i>O que Fazer Agora
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Verifique os produtos:</strong> Certifique-se de que todos os itens foram entregues corretamente.
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Avalie sua compra:</strong> Sua avaliação nos ajuda a melhorar.
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Problemas?</strong> Se houver qualquer problema, <a href="{{ route('contact') }}">entre em contato conosco</a>.
                        </li>
                        <li>
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Aproveite seus produtos:</strong> Obrigado por escolher a EntreFerragens!
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Ações -->
            <div class="text-center">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg me-3">
                    <i class="bi bi-shop me-2"></i>Continuar Comprando
                </a>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-bag me-2"></i>Meus Pedidos
                </a>
            </div>

            <!-- Contato -->
            <div class="text-center mt-4">
                <p class="text-muted">
                    Dúvidas sobre seu pedido? 
                    <a href="{{ route('contact') }}">Entre em contato conosco</a>
                </p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .success-icon {
        animation: bounce 1s ease-in-out;
    }

    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-10px);
        }
        60% {
            transform: translateY(-5px);
        }
    }

    .star-rating-input i:hover,
    .star-rating-input i.active {
        color: #FFC107 !important;
    }
</style>
@endpush

@push('scripts')
<script>
    let ratings = {};

    function setRating(element, productId) {
        const rating = element.getAttribute('data-rating');
        ratings[productId] = rating;
        
        // Atualizar visual das estrelas
        const container = element.closest('.star-rating-input');
        const stars = container.querySelectorAll('i');
        
        stars.forEach((star, index) => {
            if ((index + 1) <= rating) {
                star.classList.add('bi-star-fill');
                star.classList.remove('bi-star');
            } else {
                star.classList.remove('bi-star-fill');
                star.classList.add('bi-star');
            }
        });
    }

    function submitReview(productId) {
        const rating = ratings[productId];
        const comment = document.getElementById(`comment-${productId}`).value;

        if (!rating) {
            alert('Por favor, selecione uma classificação.');
            return;
        }

        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('rating', rating);
        formData.append('comment', comment);

        fetch('{{ route("reviews.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Obrigado pela sua avaliação!');
                document.getElementById(`comment-${productId}`).value = '';
                // Desabilitar botão de envio
                event.target.disabled = true;
                event.target.textContent = 'Avaliação Enviada';
            } else {
                alert('Erro ao enviar avaliação. Tente novamente.');
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao enviar avaliação. Tente novamente.');
        });
    }
</script>
@endpush

