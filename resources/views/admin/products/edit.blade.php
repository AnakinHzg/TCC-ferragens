@extends("layouts.admin")

@section("title", "Editar Produto")
@section("page-title", "Editar Produto")

@section("content")
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Detalhes do Produto</h5>
    </div>
    <div class="card-body">
        <form action="{{ route("admin.products.update", $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method("PUT")
            <div class="mb-3">
                <label for="name" class="form-label">Nome do Produto</label>
                <input type="text" class="form-control @error("name") is-invalid @enderror" id="name" name="name" value="{{ old("name", $product->name) }}" required>
                @error("name")
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Descrição</label>
                <textarea class="form-control @error("description") is-invalid @enderror" id="description" name="description" rows="5" required>{{ old("description", $product->description) }}</textarea>
                @error("description")
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="price" class="form-label">Preço (R$)</label>
                    <input type="number" step="0.01" class="form-control @error("price") is-invalid @enderror" id="price" name="price" value="{{ old("price", $product->price) }}" required>
                    @error("price")
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="stock" class="form-label">Estoque</label>
                    <input type="number" class="form-control @error("stock") is-invalid @enderror" id="stock" name="stock" value="{{ old("stock", $product->stock) }}" required>
                    @error("stock")
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="sku" class="form-label">SKU</label>
                    <input type="text" class="form-control @error("sku") is-invalid @enderror" id="sku" name="sku" value="{{ old("sku", $product->sku) }}" required>
                    @error("sku")
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">Categoria</label>
                <select class="form-select @error("category_id") is-invalid @enderror" id="category_id" name="category_id" required>
                    <option value="">Selecione uma categoria</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old("category_id", $product->category_id) == $category->id ? "selected" : "" }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error("category_id")
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Imagem do Produto (Upload)</label>
                <input type="file" class="form-control @error("image") is-invalid @enderror" id="image" name="image">
                @error("image")
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if($product->image)
                    <div class="mt-2">
                        <img src="{{ asset("storage/" . $product->image) }}" alt="Imagem Atual" style="max-width: 150px; border-radius: 8px;">
                        <small class="text-muted d-block mt-1">Imagem atual</small>
                    </div>
                @endif
            </div>
            <div class="mb-3">
                <label for="image_url" class="form-label">URL da Imagem do Produto</label>
                <input type="url" class="form-control @error("image_url") is-invalid @enderror" id="image_url" name="image_url" value="{{ old("image_url", $product->image_url) }}" placeholder="https://example.com/image.jpg">
                @error("image_url")
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex justify-content-end">
                <a href="{{ route("admin.products.index") }}" class="btn btn-secondary me-2">Cancelar</a>
                <button type="submit" class="btn btn-primary">Atualizar Produto</button>
            </div>
        </form>
    </div>
</div>
@endsection


