<?php $__env->startSection('title', 'Página Inicial'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="hero-section text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">EntreferFerragens</h1>
                <p class="lead mb-4">Sua loja completa de ferragens, máquinas e equipamentos. Qualidade e confiança há mais de 20 anos no mercado.</p> 
                <div class="d-flex gap-3">
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-warning btn-lg">
                    Ver Produtos
                    </a>  
                    
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <img src="https://scontent-gru2-2.xx.fbcdn.net/v/t39.30808-6/447974530_997012125759440_7288935918984522822_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=6ee11a&_nc_ohc=CtajGhPo_ngQ7kNvwFVJOCc&_nc_oc=AdmdDhxswXcoH9yDyFX0HNqRY0rtnLGM__2oHs_bz6RaOrdhng5PL8NJrX6pMEdJDnc&_nc_zt=23&_nc_ht=scontent-gru2-2.xx&_nc_gid=A6FIW2K38ga5FYkcfSOtCQ&oh=00_Aff7HP8ykIARkcSnAjVxG9f-mPv21gN0FrDeISA69H2ALQ&oe=6903FFB7" alt="Ferramentas em destaque" class="img-fluid rounded shadow-lg" width="450" height="450">
                </div>
            </div>
        </div>
    </div>
</section>



<!-- Featured Products Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold mb-3">Produtos em Destaque</h2>
                <p class="lead text-muted">Os melhores produtos com os melhores preços</p>
            </div>
        </div>

        <hr>
        
        <div class="row g-4">
            <?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6 col-lg-3">
                <div class="card product-card h-100">
                    <div class="position-relative">
                        <?php if($product->image): ?>
                            <img src="<?php echo e(asset('storage/' . $product->image)); ?>" class="card-img-top" alt="<?php echo e($product->name); ?>" style="height: 200px; object-fit: cover;">
                        <?php else: ?>
                            <img src="https://images.unsplash.com/photo-1572981779307-38b8cabb2407?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                 class="card-img-top" alt="<?php echo e($product->name); ?>" style="height: 200px; object-fit: cover;">
                        <?php endif; ?>
                        
                        <?php if($product->stock <= 5): ?>
                            <span class="position-absolute top-0 end-0 badge bg-warning text-dark m-2">
                                Últimas unidades
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title"><?php echo e($product->name); ?></h6>
                        <p class="card-text text-muted small flex-grow-1"><?php echo e(Str::limit($product->description, 80)); ?></p>
                        
                        <!-- Rating -->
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
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price">R$ <?php echo e(number_format($product->price, 2, ',', '.')); ?></span>
                            <div>
                                <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="btn btn-outline-primary btn-sm me-1">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if($product->stock > 0): ?>
                                    <button onclick="addToCart(<?php echo e($product->id); ?>)" class="btn btn-primary btn-sm">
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
        
        <div class="text-center mt-5">
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary btn-lg">
                Ver Todos os Produtos
            </a>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="display-5 fw-bold mb-4">Sobre a Empresa</h2>
                <p class="lead mb-4">
                    A EntreFerragens é uma empresa que comercializa equipamentos para Ferraria, que 
                    funciona completamente através de uma loja física e agora também através de uma loja virtual.
                </p>
                <p class="mb-4">
                    
                    A Entrefer Feragens foi fundada por Fabrício, que começou vendendo porta a porta com muito esforço e determinação. Inicialmente, ele oferecia produtos de ferragens, buscando conquistar clientes com um atendimento personalizado e de confiança. Com o tempo, seu empenho fez a empresa crescer, e ele conseguiu se estabelecer em Boituva, onde abriu a sede da empresa. A qualidade dos produtos e a credibilidade conquistada ao longo dos anos foram essenciais para o sucesso da Entrefer. Hoje, é uma referência no ramo de ferragens, fruto do trabalho árduo e da visão empreendedora de Fabrício.
                </p>
                
            </div>
            <div class="col-lg-6">
                <!-- Mapa -->
                <div id="map" style="height: 400px; width: 100%;"></div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Reviews Section -->
<?php if($recentReviews->count() > 0): ?>
<section class="py-5 bg-white">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold mb-3">O que nossos clientes dizem</h2>
                <p class="lead text-muted">Avaliações recentes dos nossos produtos</p>
            </div>
        </div>
        
        <div class="row g-4">
            <?php $__currentLoopData = $recentReviews->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <i class="bi bi-person-circle fs-2 text-muted"></i>
                            </div>
                            <div>
                                <h6 class="mb-0"><?php echo e($review->user->name); ?></h6>
                                <small class="text-muted"><?php echo e($review->created_at->format('d/m/Y')); ?></small>
                            </div>
                        </div>
                        
                        <div class="star-rating mb-2">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <?php if($i <= $review->rating): ?>
                                    <i class="bi bi-star-fill"></i>
                                <?php else: ?>
                                    <i class="bi bi-star"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        
                        <p class="card-text"><?php echo e(Str::limit($review->comment, 100)); ?></p>
                        <small class="text-muted">Produto: <?php echo e($review->product->name); ?></small>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Newsletter Section -->
<section class="py-5 newsletter-section" style="background-color: yellow; color: black;">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3">Fique por dentro das novidades</h2>
                <p class="mb-4">Receba ofertas exclusivas e lançamentos em primeira mão</p>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
// Inicializar mapa com Leaflet.js
document.addEventListener('DOMContentLoaded', function() {
    // Coordenadas exatas para Av. Profa. Célia Lurdes Vercelino, 598, Boituva - SP
    const lat = -23.2914;
    const lng = -47.6879;
    
    // Criar o mapa e definir a posição inicial
    const map = L.map('map').setView([lat, lng], 17); // Aumentei o zoom para 17 para mais detalhes
    
    // Adicionar o layer de tiles do OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Adicionar um marcador no mapa
    L.marker([lat, lng])
        .addTo(map)
        .bindPopup('<b>EntreFerragens</b><br>Av. Profa. Célia Lurdes Vercelino, 598')
        .openPopup();
});

</script>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\entreferragens\resources\views/home.blade.php ENDPATH**/ ?>