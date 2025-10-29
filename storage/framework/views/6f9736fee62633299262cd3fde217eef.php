<?php $__env->startSection('title', $product->name); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Início</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('products.index')); ?>">Produtos</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('products.category', $product->category->slug)); ?>"><?php echo e($product->category->name); ?></a></li>
            <li class="breadcrumb-item active"><?php echo e($product->name); ?></li>
        </ol>
    </nav>

    <div class="row">
        <!-- Imagem do produto -->
        <div class="col-lg-6">
            <div class="card">
                <?php if($product->image): ?>
                    <img src="<?php echo e(asset('storage/' . $product->image)); ?>" 
                         class="card-img-top" alt="<?php echo e($product->name); ?>" 
                         style="height: 500px; object-fit: cover;">
                <?php else: ?>
                    <img src="https://images.unsplash.com/photo-1572981779307-38b8cabb2407?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         class="card-img-top" alt="<?php echo e($product->name); ?>" 
                         style="height: 500px; object-fit: cover;">
                <?php endif; ?>
            </div>
        </div>

        <!-- Informações do produto -->
        <div class="col-lg-6">
            <div class="ps-lg-4">
                <h1 class="h2 mb-3"><?php echo e($product->name); ?></h1>
                
                <!-- Rating -->
                <div class="mb-3">
                    <?php
                        $avgRating = $product->reviews->where('approved', true)->avg('rating') ?? 0;
                        $reviewCount = $product->reviews->where('approved', true)->count();
                    ?>
                    
                  
                <!-- Preço -->
                <div class="mb-4">
                    <span class="h3 price">R$ <?php echo e(number_format($product->price, 2, ',', '.')); ?></span>
                </div>

                <!-- Categoria e SKU -->
                <div class="mb-4">
                    <p class="mb-1"><strong>Categoria:</strong> <?php echo e($product->category->name); ?></p>
                    <p class="mb-1"><strong>SKU:</strong> <?php echo e($product->sku); ?></p>
                    <p class="mb-1">
                        <strong>Disponibilidade:</strong> 
                        <?php if($product->stock > 0): ?>
                            <span class="text-success"><?php echo e($product->stock); ?> em estoque</span>
                        <?php else: ?>
                            <span class="text-danger">Esgotado</span>
                        <?php endif; ?>
                    </p>
                </div>

                <!-- Descrição -->
                <div class="mb-4">
                    <h5>Descrição</h5>
                    <p class="text-muted"><?php echo e($product->description); ?></p>
                </div>

                <!-- Adicionar ao carrinho -->
                <?php if($product->stock > 0): ?>
                    <div class="mb-4">
                        <div class="row g-3">
                            <div class="col-auto">
                                <label for="quantity" class="form-label">Quantidade:</label>
                                <input type="number" class="form-control" id="quantity" 
                                       value="1" min="1" max="<?php echo e($product->stock); ?>" style="width: 80px;">
                            </div>
                            <div class="col-auto d-flex align-items-end">
                                <button onclick="addToCartWithQuantity(<?php echo e($product->id); ?>)" 
                                        class="btn btn-primary btn-lg">
                                    <i class="bi bi-cart-plus me-2"></i>Adicionar ao Carrinho
                                </button>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="mb-4">
                        <button class="btn btn-secondary btn-lg" disabled>
                            <i class="bi bi-x-circle me-2"></i>Produto Esgotado
                        </button>
                    </div>
                <?php endif; ?>

              
        


                    <!-- Lista de avaliações -->
                    <div id="reviews-list">
                        <?php $__empty_1 = true; $__currentLoopData = $product->reviews->where('approved', true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="review-item mb-4">
                                <div class="d-flex align-items-start">
                                    <div class="me-3">
                                        <i class="bi bi-person-circle fs-2 text-muted"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1"><?php echo e($review->user->name); ?></h6>
                                                <div class="star-rating mb-2">
                                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                                        <?php if($i <= $review->rating): ?>
                                                            <i class="bi bi-star-fill"></i>
                                                        <?php else: ?>
                                                            <i class="bi bi-star"></i>
                                                        <?php endif; ?>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            <small class="text-muted"><?php echo e($review->created_at->format('d/m/Y')); ?></small>
                                        </div>
                                        <?php if($review->comment): ?>
                                            <p class="mb-0"><?php echo e($review->comment); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php if(!$loop->last): ?>
                                <hr>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-muted text-center py-4">
                                
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

   

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }

    .rating-input input[type="radio"] {
        display: none;
    }

    .rating-input label {
        cursor: pointer;
        color: #ddd;
        font-size: 1.2rem;
        margin-right: 0.2rem;
    }

    .rating-input label:hover,
    .rating-input label:hover ~ label,
    .rating-input input[type="radio"]:checked ~ label {
        color: var(--primary-yellow);
    }

    .review-item {
        border-bottom: 1px solid #eee;
        padding-bottom: 1rem;
    }

    .review-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Adicionar ao carrinho com quantidade
    function addToCartWithQuantity(productId) {
        const quantity = document.getElementById('quantity').value;
        addToCart(productId, parseInt(quantity));
    }

    // Formulário de avaliação
    <?php if(auth()->guard()->check()): ?>
    document.getElementById('reviewForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        
        if (!data.rating) {
            showNotification('Por favor, selecione uma nota', 'error');
            return;
        }
        
        fetch('<?php echo e(route("reviews.store")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                this.reset();
                // Recarregar a página após 2 segundos para mostrar a nova avaliação
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            showNotification('Erro ao enviar avaliação', 'error');
        });
    });
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\entreferragens\resources\views/products/show.blade.php ENDPATH**/ ?>