@extends('layouts.admin')

@section('title', 'Gerenciar Produtos')
@section('page-title', 'Produtos')

@section('content')
<!-- Header with actions -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Gerenciar Produtos</h4>
        <p class="text-muted mb-0">{{ $products->total() }} produtos encontrados</p>
    </div>
    <div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Novo Produto
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.products.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Buscar</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Nome ou SKU">
                </div>
                <div class="col-md-3">
                    <label for="category" class="form-label">Categoria</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">Todas as categorias</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="stock_status" class="form-label">Estoque</label>
                    <select class="form-select" id="stock_status" name="stock_status">
                        <option value="">Todos</option>
                        <option value="in_stock" {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>Em estoque</option>
                        <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>Estoque baixo</option>
                        <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>Esgotado</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="sort" class="form-label">Ordenar por</label>
                    <select class="form-select" id="sort" name="sort">
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nome</option>
                        <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Mais recentes</option>
                        <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>Preço</option>
                        <option value="stock" {{ request('sort') == 'stock' ? 'selected' : '' }}>Estoque</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-search me-2"></i>Filtrar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-body p-0">
        @if($products->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>SKU</th>
                            <th>Categoria</th>
                            <th>Preço</th>
                            <th>Estoque</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                             alt="{{ $product->name }}" 
                                             class="me-3 rounded" 
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="me-3 bg-light rounded d-flex align-items-center justify-content-center" 
                                             style="width: 50px; height: 50px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h6 class="mb-0">{{ $product->name }}</h6>
                                        <small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <code>{{ $product->sku }}</code>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark">{{ $product->category->name }}</span>
                            </td>
                            <td>
                                <strong>R$ {{ number_format($product->price, 2, ',', '.') }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-{{ $product->stock == 0 ? 'danger' : ($product->stock <= 5 ? 'warning' : 'success') }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td>
                                @if($product->stock > 0)
                                    <span class="badge bg-success">Disponível</span>
                                @else
                                    <span class="badge bg-danger">Esgotado</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('products.show', $product->slug) }}" 
                                       class="btn btn-sm btn-outline-info" 
                                       target="_blank" 
                                       title="Ver no site">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product->id) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-danger" 
                                            onclick="deleteProduct({{ $product->id }})"
                                            title="Excluir">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <h4 class="mt-3">Nenhum produto encontrado</h4>
                <p class="text-muted">Tente ajustar os filtros ou adicione um novo produto.</p>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Adicionar Produto
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Bulk Actions (if needed) -->
@if($products->count() > 0)
<div class="card mt-4">
    <div class="card-body">
        <h6 class="card-title">Ações em Lote</h6>
        <div class="row">
            <div class="col-md-6">
                <div class="input-group">
                    <select class="form-select" id="bulkAction">
                        <option value="">Selecione uma ação</option>
                        <option value="update_stock">Atualizar Estoque</option>
                        <option value="change_category">Alterar Categoria</option>
                        <option value="apply_discount">Aplicar Desconto</option>
                    </select>
                    <button class="btn btn-outline-secondary" type="button" onclick="executeBulkAction()">
                        Executar
                    </button>
                </div>
            </div>
            <div class="col-md-6">
                <small class="text-muted">
                    Selecione os produtos usando as caixas de seleção e escolha uma ação para executar em lote.
                </small>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    // Delete product
    function deleteProduct(productId) {
        if (confirmDelete('Tem certeza que deseja excluir este produto? Esta ação não pode ser desfeita.')) {
            fetch(`/admin/products/${productId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Erro ao excluir produto: ' + data.message);
                }
            })
            .catch(error => {
                alert('Erro ao excluir produto');
            });
        }
    }

    // Bulk actions (placeholder)
    function executeBulkAction() {
        const action = document.getElementById('bulkAction').value;
        if (!action) {
            alert('Selecione uma ação');
            return;
        }
        
        // Get selected products
        const selectedProducts = document.querySelectorAll('input[name="selected_products[]"]:checked');
        if (selectedProducts.length === 0) {
            alert('Selecione pelo menos um produto');
            return;
        }
        
        // Implement bulk actions as needed
        alert('Funcionalidade em desenvolvimento');
    }

    // Auto-submit form on filter change
    document.getElementById('category').addEventListener('change', function() {
        this.form.submit();
    });

    document.getElementById('stock_status').addEventListener('change', function() {
        this.form.submit();
    });

    document.getElementById('sort').addEventListener('change', function() {
        this.form.submit();
    });
</script>
@endpush

