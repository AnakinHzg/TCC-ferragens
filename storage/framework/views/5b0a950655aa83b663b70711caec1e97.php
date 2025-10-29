<?php $__env->startSection('title', 'Produtos'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Início</a></li>
            <li class="breadcrumb-item active">Produtos</li>
        </ol>
    </nav>

    <div class="row">
        <!-- CATEGORIAS (ESQUERDA) -->
        <div class="col-lg-3">
            <div class="mb-4">
                <h6>Categorias</h6>
                <div class="list-group list-group-flush">
                    <a href="<?php echo e(route('products.index')); ?>" 
                       class="list-group-item list-group-item-action border-0 <?php echo e(!request('category') ? 'active' : ''); ?>">
                        Todas as categorias
                    </a>

                    
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('products.index', ['category' => $category->slug])); ?>"
                           class="list-group-item list-group-item-action border-0 <?php echo e(request('category') == $category->slug ? 'active' : ''); ?>">
                            <?php echo e($category->name); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- FILTRO DE DISPONIBILIDADE -->
            <div class="mb-4">
             
                    <input class="form-check-input" type="checkbox" id="in_stock" 
                           <?php echo e(request('in_stock') ? 'checked' : ''); ?>>
                
                    </label>
                
            </div>
        </div>

        <!-- PRODUTOS (DIREITA) -->
        <div class="col-lg-9">
            <?php if($products->count() > 0): ?>
                <div class="row g-4">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-6 col-xl-4">
                        <div class="card product-card h-100">
                            <div class="position-relative">
                                <?php if($product->image): ?>
                                    <img src="<?php echo e(asset('storage/' . $product->image)); ?>" 
                                         class="card-img-top" alt="<?php echo e($product->name); ?>" 
                                         style="height: 200px; object-fit: cover;">
                                <?php else: ?>
                                    <img src="https://images.unsplash.com/photo-1572981779307-38b8cabb2407?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                         class="card-img-top" alt="<?php echo e($product->name); ?>" 
                                         style="height: 200px; object-fit: cover;">
                                <?php endif; ?>

                                <?php if($product->stock <= 5 && $product->stock > 0): ?>
                                    <span class="position-absolute top-0 end-0 badge bg-warning text-dark m-2">
                                        Últimas unidades
                                    </span>
                                <?php elseif($product->stock == 0): ?>
                                    <span class="position-absolute top-0 end-0 badge bg-danger m-2">
                                        Esgotado
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title"><?php echo e($product->name); ?></h6>
                                <p class="card-text text-muted small flex-grow-1">
                                    <?php echo e(Str::limit($product->description, 80)); ?>

                                </p>

                                <!-- Avaliação -->
                                <div class="mb-2">
                                    <?php
                                        $avgRating = $product->reviews->where('approved', true)->avg('rating') ?? 0;
                                        $reviewCount = $product->reviews->where('approved', true)->count();
                                    ?>
                                    
                                    <div class="star-rating">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <?php if($i <= $avgRating): ?>
                                                <i class="bi bi-star-fill"></i>
                                            <?php else: ?>
                                                <i class="bi bi-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                        <small class="text-muted ms-1">(<?php echo e($reviewCount); ?>)</small>
                                    </div>
                                </div>

                                <!-- Categoria -->
                                <div class="mb-2">
                                    <span class="badge bg-light text-dark"><?php echo e($product->category->name); ?></span>
                                </div>

                                <!-- Ações -->
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <span class="price">R$ <?php echo e(number_format($product->price, 2, ',', '.')); ?></span>
                                    <div>
                                        <a href="<?php echo e(route('products.show', $product->slug)); ?>" 
                                           class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if($product->stock > 0): ?>
                                            <button onclick="addToCart(<?php echo e($product->id); ?>)" 
                                                    class="btn btn-primary btn-sm">
                                                <i class="bi bi-cart-plus"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-secondary btn-sm" disabled>
                                                Esgotado
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <!-- Paginação -->
                <div class="d-flex justify-content-center mt-5">
                    <?php echo e($products->appends(request()->query())->links()); ?>

                </div>
            <?php else: ?>
                <!-- Nenhum produto encontrado -->
                <div class="text-center py-5">
                    <i class="bi bi-search display-1 text-muted"></i>
                    <h3 class="mt-3">Nenhum produto encontrado</h3>
                    <p class="text-muted">Tente ajustar os filtros ou buscar por outros termos.</p>
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary">
                        Ver todos os produtos
                    </a>
                </div>
            <?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\entreferragens\resources\views/products/index.blade.php ENDPATH**/ ?>