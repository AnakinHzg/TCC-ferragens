<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'EntreFerragens')); ?> - <?php echo $__env->yieldContent('title', 'Loja de Ferragens'); ?></title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:300,400,600,700" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- Scripts -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/sass/app.scss', 'resources/js/app.js']); ?>

    <style>
        :root {
            --primary-yellow: #FFD700;
            --dark-yellow: #FFC107;
            --light-gray: #F8F9FA;
            --medium-gray: #6C757D;
            --dark-gray: #343A40;
            --black: #000000;
            --white: #FFFFFF;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--light-gray);
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--black) !important;
        }

        .navbar {
            background-color: var(--white) !important;
            border-bottom: 3px solid var(--primary-yellow);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .btn-primary {
            background-color: var(--primary-yellow);
            border-color: var(--primary-yellow);
            color: var(--black);
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: var(--dark-yellow);
            border-color: var(--dark-yellow);
            color: var(--black);
        }

        .btn-secondary {
            background-color: var(--medium-gray);
            border-color: var(--medium-gray);
        }

        .text-primary {
            color: var(--primary-yellow) !important;
        }

        .bg-primary {
            background-color: var(--primary-yellow) !important;
        }

        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .footer {
            background-color: #000000;
            color: var(--white);
            margin-top: auto;
        }

        .product-card {
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .price {
            color: var(--primary-yellow);
            font-weight: 700;
            font-size: 1.2em;
        }

        .cart-badge {
            background-color: var(--primary-yellow);
            color: var(--black);
        }

        .sidebar {
            background-color: var(--white);
            border-right: 1px solid #dee2e6;
            min-height: calc(100vh - 76px);
        }

        .sidebar .nav-link {
            color: var(--dark-gray);
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            margin-bottom: 0.25rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: var(--primary-yellow);
            color: var(--black);
        }

        .hero-section {
            background: var(--black); /* Alterado de gradiente amarelo para preto */
            color: var(--white);
            padding: 5rem 0; /* Aumentando o padding para melhor visualização */
        }

        .category-card {
            background-color: var(--white);
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .category-card:hover {
            border-color: var(--primary-yellow);
            transform: translateY(-3px);
        }

        .star-rating {
            color: var(--primary-yellow);
        }

        .breadcrumb {
            background-color: transparent;
        }

        .breadcrumb-item.active {
            color: var(--medium-gray);
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(255, 215, 0, 0.1);
        }

        .admin-sidebar {
            background-color: var(--dark-gray);
            color: var(--black);
        }

        .admin-sidebar .nav-link {
            color: var(--black);
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background-color: var(--primary-yellow);
            color: var(--black);
        }

        
        
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div id="app" class="d-flex flex-column min-vh-100">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-md navbar-light">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="<?php echo e(route('home')); ?>">
                    <i><img src="imagens/logo.jpg" alt=""></i>
                    <strong>EntreferFerragens</strong>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('home')); ?>">Início</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('products.index')); ?>">Produtos</a>
                        </li>
                       
                       
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav">
                        <?php if(auth()->guard()->guest()): ?>
                            <?php if(Route::has('login')): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo e(route('login')); ?>">Login</a>
                                </li>
                            <?php endif; ?>

                            <?php if(Route::has('register')): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo e(route('register')); ?>">Cadastrar</a>
                                </li>
                            <?php endif; ?>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link position-relative" href="<?php echo e(route('cart.index')); ?>">
                                    <i class="bi bi-cart3"></i>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill cart-badge" id="cart-count">
                                        0
                                    </span>
                                </a>
                            </li>
                            
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle me-1"></i>
                                    <?php echo e(Auth::user()->name); ?>

                                </a>

                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="<?php echo e(route('orders.index')); ?>">
                                        <i class="bi bi-bag me-2"></i>Meus Pedidos
                                    </a>
                                    
                                    <?php if(Auth::user()->is_admin): ?>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="<?php echo e(route('admin.dashboard')); ?>">
                                            <i class="bi bi-gear me-2"></i>Painel Admin
                                        </a>
                                    <?php endif; ?>
                                    
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="<?php echo e(route('logout')); ?>"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i>Sair
                                    </a>

                                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                        <?php echo csrf_field(); ?>
                                    </form>
                                </div>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-grow-1">
            <?php if(session('success')): ?>
                <div class="container mt-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="container mt-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <!-- Footer -->
        <footer class="footer py-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-3">
                        <h5 class="text-warning">Categoria</h5>
                        <ul class="list-unstyled">
                            <li><a href="<?php echo e(route('products.category', 'maquinas')); ?>" class="text-light text-decoration-none">Todas as Categorias</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <h5 class="text-warning">Cliente</h5>
                        <ul class="list-unstyled">
                            <?php if(auth()->guard()->check()): ?>
                                <li><a href="<?php echo e(route('orders.index')); ?>" class="text-light text-decoration-none">Meus Pedidos</a></li>
                                <li><a href="<?php echo e(route('cart.index')); ?>" class="text-light text-decoration-none">Carrinho</a></li>
                            <?php else: ?>
                                <li><a href="<?php echo e(route('login')); ?>" class="text-light text-decoration-none">Login</a></li>
                                <li><a href="<?php echo e(route('register')); ?>" class="text-light text-decoration-none">Cadastrar</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <h5 class="text-warning">Fale conosco</h5>
                        <ul class="list-unstyled">
                            <li><a href="<?php echo e(route('contact')); ?>" class="text-light text-decoration-none">Contato</a></li>
                            
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <h5 class="text-warning">Institucional</h5>
                        <div class="d-flex">
                            <a href="https://wa.me/551599672359" target="_blank" class="text-warning me-3"><i class="bi bi-whatsapp fs-4"></i></a>
                            <a href="https://www.facebook.com/entreferferragens/" target="_blank" class="text-warning me-3"><i class="bi bi-facebook fs-4"></i></a>
                            <a href="https://www.instagram.com/entreferferragens/" target="_blank" class="text-warning"><i class="bi bi-instagram fs-4"></i></a>
                        </div>
                    </div>
                </div>
               
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0">&copy; 2025 EntreFerragens. Todos os direitos reservados.</p>
                    </div>
                
                </div>
            </div>
        </footer>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        // Atualizar contador do carrinho
        <?php if(auth()->guard()->check()): ?>
        function updateCartCount() {
            fetch('<?php echo e(route("cart.count")); ?>', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
                .then(response => response.json())
                .then(data => {
                    const cartBadge = document.getElementById('cart-count');
                    if (cartBadge) {
                        cartBadge.textContent = data.count;
                        cartBadge.style.display = data.count > 0 ? 'inline' : 'none';
                    }
                })
                .catch(error => {
                    console.error('Erro ao atualizar contador do carrinho:', error);
                });
        }

        // Atualizar contador ao carregar a página
        document.addEventListener('DOMContentLoaded', updateCartCount);
        <?php endif; ?>

        // Função para adicionar ao carrinho
        function addToCart(productId, quantity = 1) {
            <?php if(auth()->guard()->check()): ?>
            fetch('<?php echo e(route("cart.add")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartCount();
                    // Mostrar notificação de sucesso
                    showNotification(data.message, 'success');
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                showNotification('Erro ao adicionar produto ao carrinho', 'error');
            });
            <?php else: ?>
            window.location.href = '<?php echo e(route("login")); ?>';
            <?php endif; ?>
        }

        // Função para mostrar notificações
        function showNotification(message, type) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const alertHtml = `
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
                     style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', alertHtml);
            
            // Auto-remover após 5 segundos
            setTimeout(() => {
                const alert = document.querySelector('.alert.position-fixed');
                if (alert) {
                    alert.remove();
                }
            }, 5000);
        }
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\entreferragens\resources\views/layouts/app.blade.php ENDPATH**/ ?>