@extends('layouts.app')

@section('title', 'Resultados da Busca')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Início</a></li>
            <li class="breadcrumb-item active">Resultados da Busca</li>
        </ol>
    </nav>

    <!-- Resultados da Busca -->
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="bi bi-search me-2"></i>
                Resultados para: "{{ $query }}"
                <small class="text-muted">({{ $products->total() }} produtos encontrados)</small>
            </h2>
        </div>
    </div>

    @if($products->isEmpty())
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Nenhum produto encontrado para sua busca. Tente outros termos.
        </div>
    @else
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-12">
                <div class="card product-card h-100 border-0 shadow-sm hover-effect" onclick="window.location.href='{{ route('products.show', $product->slug) }}'">
                    <div class="row g-0">
                        <div class="col-md-3">
                            <div class="position-relative h-100">
                                <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                                    <img src="{{ $product->image_url }}" 
                                         alt="{{ $product->name }}" 
                                         class="img-fluid rounded-start h-100 w-100 object-fit-cover">
                                    @if($product->discount_percent > 0)
                                        <div class="badge bg-danger position-absolute top-0 start-0 m-3">
                                            -{{ $product->discount_percent }}%
                                        </div>
                                    @endif
                                </a>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="card-body d-flex flex-column h-100">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                                            <h5 class="card-title mb-1 text-dark">{{ $product->name }}</h5>
                                            <p class="text-muted mb-2">
                                                <i class="bi bi-tag-fill me-1"></i>
                                                {{ $product->category->name }}
                                            </p>
                                        </a>
                                    </div>
                                    <div class="text-end">
                                        @if($product->old_price > $product->price)
                                            <del class="text-muted small">R$ {{ number_format($product->old_price, 2, ',', '.') }}</del><br>
                                        @endif
                                        <span class="fs-4 fw-bold text-primary">
                                            R$ {{ number_format($product->price, 2, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                                
                                <p class="card-text flex-grow-1 mt-2">
                                    {{ Str::limit($product->description, 150) }}
                                </p>
                                
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            @if($product->stock > 0)
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>Em Estoque
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-x-circle me-1"></i>Fora de Estoque
                                                </span>
                                            @endif
                                        </div>
                                        <div class="btn-group">
                                            <a href="{{ route('products.show', $product->slug) }}" 
                                               class="btn btn-outline-primary">
                                                <i class="bi bi-eye me-1"></i>Ver Detalhes
                                            </a>
                                            @if($product->stock > 0)
                                                <button type="button" 
                                                        class="btn btn-primary add-to-cart"
                                                        data-product-id="{{ $product->id }}">
                                                    <i class="bi bi-cart-plus me-1"></i>Adicionar
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Paginação -->
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    @endif
</div>

<!-- Estilos customizados -->
<style>
.product-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.object-fit-cover {
    object-fit: cover;
}

.hover-effect {
    cursor: pointer;
}

/* Estilização da paginação */
.pagination {
    --bs-pagination-color: var(--bs-primary);
    --bs-pagination-hover-color: var(--bs-primary);
    --bs-pagination-focus-color: var(--bs-primary);
    --bs-pagination-active-bg: var(--bs-primary);
    --bs-pagination-active-border-color: var(--bs-primary);
}

/* Animação para o badge de desconto */
.badge {
    transition: transform 0.2s ease-in-out;
}

.product-card:hover .badge {
    transform: scale(1.1);
}

/* Estilos responsivos */
@media (max-width: 768px) {
    .product-card .row {
        flex-direction: column;
    }
    
    .product-card .col-md-3 {
        height: 200px;
    }
    
    .product-card .card-body {
        padding-top: 1rem;
    }
}
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Adicionar ao carrinho
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            
            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mostrar mensagem de sucesso
                    alert('Produto adicionado ao carrinho!');
                    // Atualizar contador do carrinho se necessário
                    if (typeof updateCartCount === 'function') {
                        updateCartCount();
                    }
                } else {
                    alert(data.message || 'Erro ao adicionar ao carrinho');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao adicionar ao carrinho');
            });
        });
    });
});
</script>
@endpush
@endsection