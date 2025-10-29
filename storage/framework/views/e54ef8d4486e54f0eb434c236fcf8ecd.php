<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <title><?php echo $__env->yieldContent('title', 'Painel Administrativo'); ?> - EntreFerragens</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>


        :root {
            --admin-bg: #000000;
            --admin-panel: #0d0d0d;
            --admin-muted: #bfbfbf;
            --admin-white: #ffffff;
        }

        body {
            background-color: var(--admin-bg);
            color: var(--admin-white);
        }

        .sidebar {
            min-height: 100vh;
            min-width: 100vw;
            background: linear-gradient(135deg, var(--admin-panel) 0%, #111111 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.5);
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1rem;
            margin: 0.25rem 0;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: var(--admin-white);
            background-color: rgba(255,255,255,0.06);
            transform: translateX(5px);
        }

        .sidebar .nav-link i {
            width: 20px;
            margin-right: 0.5rem;
        }

        .main-content {
            padding: 2rem;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            background: transparent;
            border-radius: 15px 15px 0 0 !important;
            border: none;
            color: var(--admin-white);
            font-weight: 600;
        }

        .btn-primary {
            background: #000000;
            border: 1px solid rgba(255,255,255,0.08);
            color: var(--admin-white);
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #111111;
            color: var(--admin-white);
        }

        .stats-card {
            background: linear-gradient(135deg, #0b0b0b 0%, #0f0f0f 100%);
            border-left: 4px solid rgba(255,255,255,0.06);
        }

        .table th {
            background-color: transparent;
            border: none;
            font-weight: 600;
            color: var(--admin-muted);
        }

        .navbar-brand {
            font-weight: bold;
            color: var(--admin-white) !important;
        }

        .breadcrumb-item.active {
            color: var(--primary-gray);
        }

        .alert-warning {
            background-color: rgba(255, 255, 255, 0.04);
            border-color: rgba(255,255,255,0.06);
            color: var(--admin-muted);
        }


        .hero-section {
    background-color: #000000; /* ou qualquer cor de fundo escura */
    color: #ffffff; /* deixa todo o texto da seção branco */
    padding: 4rem 0;
}

    </style>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <!-- Logo -->
                    <div class="text-center mb-4">
                        <h4 class="text-white">
                            <i class="bi bi-gear-fill me-2" style="color: var(--primary-yellow);"></i>
                            Admin Panel
                        </h4>
                        <small class="text-light">EntreFerragens</small>
                    </div>

                    <!-- Navigation -->
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>" 
                               href="<?php echo e(route('admin.dashboard')); ?>">
                                <i class="bi bi-speedometer2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('admin.products.index') ? 'active' : ''); ?>" 
                               href="<?php echo e(route('admin.products.index')); ?>">
                                <i class="bi bi-box-seam"></i>Produtos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('admin.products.create') ? 'active' : ''); ?>" 
                               href="<?php echo e(route('admin.products.create')); ?>">
                                <i class="bi bi-plus-circle"></i>Adicionar Produto
                            </a>
                        </li>
                        
                        
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>" 
                               href="<?php echo e(route('admin.users.index')); ?>">
                                <i class="bi bi-people"></i>Usuários
                            </a>
                        </li>
                        
                        <!-- Avaliações removed per request -->
                        
                        <hr class="text-light">
                        
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('home')); ?>" target="_blank">
                                <i class="bi bi-globe"></i>Ver Site
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('logout')); ?>"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-right"></i>Sair
                            </a>
                        </li>
                    </ul>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Top navbar -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
                    
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <span class="navbar-text me-3">
                                Olá, <strong><?php echo e(Auth::user()->name); ?></strong>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Breadcrumb -->
                <?php if(isset($breadcrumbs)): ?>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $breadcrumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($loop->last): ?>
                                <li class="breadcrumb-item active"><?php echo e($breadcrumb['title']); ?></li>
                            <?php else: ?>
                                <li class="breadcrumb-item">
                                    <a href="<?php echo e($breadcrumb['url']); ?>"><?php echo e($breadcrumb['title']); ?></a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ol>
                </nav>
                <?php endif; ?>

                <!-- Content -->
                <div class="main-content">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i><?php echo e(session('error')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if(session('warning')): ?>
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i><?php echo e(session('warning')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Logout form -->
    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
        <?php echo csrf_field(); ?>
    </form>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 5000);
            });
        });

        // Confirm delete actions
        function confirmDelete(message = 'Tem certeza que deseja excluir este item?') {
            return confirm(message);
        }

        // Format currency
        function formatCurrency(value) {
            return new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            }).format(value);
        }

        // Format date
        function formatDate(date) {
            return new Date(date).toLocaleDateString('pt-BR');
        }
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>

<?php /**PATH C:\xampp\htdocs\entreferragens\resources\views/layouts/admin.blade.php ENDPATH**/ ?>