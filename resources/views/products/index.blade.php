@extends('layouts.app')

@section('title', 'Produtos')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Início</a></li>
            <li class="breadcrumb-item active">Produtos</li>
        </ol>
    </nav>

    <div class="row">
        <!-- CATEGORIAS (ESQUERDA) -->
        <div class="col-lg-3">
            <div class="mb-4">
                <h6>Categorias</h6>
                <div class="list-group list-group-flush">
                    <a href="{{ route('products.index') }}" 
                       class="list-group-item list-group-item-action border-0 {{ !request('category') ? 'active' : '' }}">
                        Todas as categorias
                    </a>

                    {{-- Loop dinâmico --}}
                    @foreach($categories as $category)
                        <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                           class="list-group-item list-group-item-action border-0 {{ request('category') == $category->slug ? 'active' : '' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- FILTRO DE DISPONIBILIDADE -->
            <div class="mb-4">
             
                    <input class="form-check-input" type="checkbox" id="in_stock" 
                           {{ request('in_stock') ? 'checked' : '' }}>
                
                    </label>
                
            </div>
        </div>

        <!-- PRODUTOS (DIREITA) -->
        <div class="col-lg-9">
            @if($products->count() > 0)
                <div class="row g-4">
                    @foreach($products as $product)
                    <div class="col-md-6 col-xl-4">
                        <div class="card product-card h-100">
                            <div class="position-relative">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         class="card-img-top" alt="{{ $product->name }}" 
                                         style="height: 200px; object-fit: cover;">
                                @else
                                    <img src="https://images.unsplash.com/photo-1572981779307-38b8cabb2407?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                         class="card-img-top" alt="{{ $product->name }}" 
                                         style="height: 200px; object-fit: cover;">
                                @endif

                                @if($product->stock <= 5 && $product->stock > 0)
                                    <span class="position-absolute top-0 end-0 badge bg-warning text-dark m-2">
                                        Últimas unidades
                                    </span>
                                @elseif($product->stock == 0)
                                    <span class="position-absolute top-0 end-0 badge bg-danger m-2">
                                        Esgotado
                                    </span>
                                @endif
                            </div>

                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title">{{ $product->name }}</h6>
                                <p class="card-text text-muted small flex-grow-1">
                                    {{ Str::limit($product->description, 80) }}
                                </p>

                                <!-- Avaliação -->
                                <div class="mb-2">
                                    @php
                                        $avgRating = $product->reviews->where('approved', true)->avg('rating') ?? 0;
                                        $reviewCount = $product->reviews->where('approved', true)->count();
                                    @endphp
                                    
                                    <div class="star-rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $avgRating)
                                                <i class="bi bi-star-fill"></i>
                                            @else
                                                <i class="bi bi-star"></i>
                                            @endif
                                        @endfor
                                        <small class="text-muted ms-1">({{ $reviewCount }})</small>
                                    </div>
                                </div>

                                <!-- Categoria -->
                                <div class="mb-2">
                                    <span class="badge bg-light text-dark">{{ $product->category->name }}</span>
                                </div>

                                <!-- Ações -->
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <span class="price">R$ {{ number_format($product->price, 2, ',', '.') }}</span>
                                    <div>
                                        <a href="{{ route('products.show', $product->slug) }}" 
                                           class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($product->stock > 0)
                                            <button onclick="addToCart({{ $product->id }})" 
                                                    class="btn btn-primary btn-sm">
                                                <i class="bi bi-cart-plus"></i>
                                            </button>
                                        @else
                                            <button class="btn btn-secondary btn-sm" disabled>
                                                Esgotado
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Paginação -->
                <div class="d-flex justify-content-center mt-5">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @else
                <!-- Nenhum produto encontrado -->
                <div class="text-center py-5">
                    <i class="bi bi-search display-1 text-muted"></i>
                    <h3 class="mt-3">Nenhum produto encontrado</h3>
                    <p class="text-muted">Tente ajustar os filtros ou buscar por outros termos.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">
                        Ver todos os produtos
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Script para filtro de disponibilidade -->
<script>
    document.getElementById('in_stock').addEventListener('change', function() {
        const url = new URL(window.location);
        if (this.checked) {
            url.searchParams.set('in_stock', '1');
        } else {
            url.searchParams.delete('in_stock');
        }
        window.location = url;
    });
</script>
@endsection
