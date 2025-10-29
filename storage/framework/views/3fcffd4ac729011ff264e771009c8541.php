<?php $__env->startSection('title', 'Dashboard Administrativo'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total de Produtos</div>
                        <div class="h5 mb-0 font-weight-bold"><?php echo e($stats['total_products']); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-box-seam display-4 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Usuários Ativos</div>
                        <div class="h5 mb-0 font-weight-bold"><?php echo e($stats['active_users']); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-people display-4 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




<!-- Recent Activity -->


    <!-- Low Stock Products -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle me-2"></i>Estoque Baixo</span>
                <a href="<?php echo e(route('admin.products.index', ['low_stock' => 1])); ?>" class="btn btn-sm btn-outline-warning">Ver Todos</a>
            </div>
            <div class="card-body p-0">
                <?php if($lowStockProducts->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>SKU</th>
                                    <th>Estoque</th>
                                    <th>Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if($product->image): ?>
                                                <img src="<?php echo e(asset('storage/' . $product->image)); ?>" 
                                                     alt="<?php echo e($product->name); ?>" 
                                                     class="me-2 rounded" 
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            <?php endif; ?>
                                            <span><?php echo e(Str::limit($product->name, 30)); ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo e($product->sku); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo e($product->stock == 0 ? 'danger' : 'warning'); ?>">
                                            <?php echo e($product->stock); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?php echo e(route('admin.products.edit', $product->id)); ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-check-circle display-4 text-success"></i>
                        <p class="text-muted mt-2">Todos os produtos com estoque adequado</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning me-2"></i>Ações Rápidas
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle me-2"></i>Novo Produto
                        </a>
                    </div>
                        
                        <div class="col-md-3 mb-3">
                            <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-outline-primary w-100">
                                <i class="bi bi-people me-2"></i>Gerenciar Usuários
                            </a>
                        </div>
                      
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Sales Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($salesData['labels']); ?>,
            datasets: [{
                label: 'Vendas (R$)',
                data: <?php echo json_encode($salesData['data']); ?>,
                borderColor: '#FFC107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'R$ ' + value.toLocaleString('pt-BR');
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Category Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryChart = new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($categoryData['labels']); ?>,
            datasets: [{
                data: <?php echo json_encode($categoryData['data']); ?>,
                backgroundColor: [
                    '#FFC107',
                    '#6C757D',
                    '#28A745',
                    '#DC3545',
                    '#17A2B8',
                    '#FD7E14'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\entreferragens\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>