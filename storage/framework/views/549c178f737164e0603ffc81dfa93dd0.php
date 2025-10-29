<?php $__env->startSection('title', 'Pedido Realizado com Sucesso'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Sucesso -->
            <div class="text-center mb-5">
                <div class="success-icon mb-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                </div>
                <h1 class="h2 mb-3">Pedido Realizado com Sucesso!</h1>
                <p class="lead text-muted">
                    Obrigado por sua compra! Seu pedido foi recebido e está sendo processado.
                </p>
            </div>

            <!-- Detalhes do pedido -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt me-2"></i>Detalhes do Pedido
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Número do Pedido:</strong> #<?php echo e($order->order_number); ?></p>
                            <p><strong>Data:</strong> <?php echo e($order->created_at->format('d/m/Y H:i')); ?></p>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-warning"><?php echo e(ucfirst($order->status)); ?></span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Forma de Pagamento:</strong> <?php echo e(ucfirst(str_replace('_', ' ', $order->payment_method))); ?></p>
                            <p><strong>Total:</strong> 
                                <span class="price h5">R$ <?php echo e(number_format($order->total, 2, ',', '.')); ?></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Itens do pedido -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Itens do Pedido</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produto</th>
                                    <th>Preço</th>
                                    <th>Quantidade</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if($item->product->image): ?>
                                                <img src="<?php echo e(asset('storage/' . $item->product->image)); ?>" 
                                                     alt="<?php echo e($item->product->name); ?>" 
                                                     class="me-3 rounded" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="me-3 bg-light rounded d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <h6 class="mb-0"><?php echo e($item->product->name); ?></h6>
                                                <small class="text-muted">SKU: <?php echo e($item->product->sku); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <span class="price">R$ <?php echo e(number_format($item->price, 2, ',', '.')); ?></span>
                                    </td>
                                    <td class="align-middle"><?php echo e($item->quantity); ?></td>
                                    <td class="align-middle">
                                        <strong class="price">R$ <?php echo e(number_format($item->price * $item->quantity, 2, ',', '.')); ?></strong>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3" class="text-end">Total do Pedido:</th>
                                    <th>
                                        <span class="price h5">R$ <?php echo e(number_format($order->total, 2, ',', '.')); ?></span>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Endereço de entrega -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-truck me-2"></i>Endereço de Entrega
                    </h5>
                </div>
                <div class="card-body">
                    <?php
                        $address = json_decode($order->shipping_address, true);
                    ?>
                    <address class="mb-0">
                        <strong><?php echo e($address['name']); ?></strong><br>
                        <?php echo e($address['address']); ?><br>
                        <?php echo e($address['city']); ?>, <?php echo e($address['state']); ?> - <?php echo e($address['zip_code']); ?><br>
                        <i class="bi bi-telephone me-1"></i><?php echo e($address['phone']); ?>

                    </address>
                </div>
            </div>

            <!-- Próximos passos -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>Próximos Passos
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="bi bi-1-circle text-primary me-2"></i>Confirmação</h6>
                            <p class="small text-muted">Você receberá um e-mail de confirmação em breve.</p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-2-circle text-primary me-2"></i>Processamento</h6>
                            <p class="small text-muted">Seu pedido será processado em até 1 dia útil.</p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-3-circle text-primary me-2"></i>Envio</h6>
                            <p class="small text-muted">Você receberá o código de rastreamento por e-mail.</p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-4-circle text-primary me-2"></i>Entrega</h6>
                            <p class="small text-muted">Prazo de entrega: 5 a 10 dias úteis.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ações -->
            <div class="text-center">
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary btn-lg me-3">
                    <i class="bi bi-shop me-2"></i>Continuar Comprando
                </a>
                <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-house me-2"></i>Voltar ao Início
                </a>
            </div>

            <!-- Contato -->
            <div class="text-center mt-4">
                <p class="text-muted">
                    Dúvidas sobre seu pedido? 
                    <a href="mailto:contato@entreferragens.com">Entre em contato conosco</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .success-icon {
        animation: bounce 1s ease-in-out;
    }

    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-10px);
        }
        60% {
            transform: translateY(-5px);
        }
    }
</style>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\entreferragens\resources\views/orders/success.blade.php ENDPATH**/ ?>