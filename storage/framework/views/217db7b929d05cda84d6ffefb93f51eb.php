<?php $__env->startSection("title", "Gerenciar Pedidos"); ?>
<?php $__env->startSection("page-title", "Pedidos"); ?>

<?php $__env->startSection("content"); ?>
<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Gerenciar Pedidos</h4>
        <p class="text-muted mb-0"><?php echo e($orders->total()); ?> pedidos encontrados</p>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route("admin.orders.index")); ?>">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Buscar</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="<?php echo e(request("search")); ?>" placeholder="Número do pedido ou cliente">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Todos os status</option>
                        <option value="pending" <?php echo e(request("status") == "pending" ? "selected" : ""); ?>>Pendente</option>
                        <option value="confirmed" <?php echo e(request("status") == "confirmed" ? "selected" : ""); ?>>Confirmado</option>
                        <option value="processing" <?php echo e(request("status") == "processing" ? "selected" : ""); ?>>Processando</option>
                        <option value="shipped" <?php echo e(request("status") == "shipped" ? "selected" : ""); ?>>Enviado</option>
                        <option value="delivered" <?php echo e(request("status") == "delivered" ? "selected" : ""); ?>>Entregue</option>
                        <option value="cancelled" <?php echo e(request("status") == "cancelled" ? "selected" : ""); ?>>Cancelado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="sort" class="form-label">Ordenar por</label>
                    <select class="form-select" id="sort" name="sort">
                        <option value="created_at" <?php echo e(request("sort") == "created_at" ? "selected" : ""); ?>>Mais recentes</option>
                        <option value="total" <?php echo e(request("sort") == "total" ? "selected" : ""); ?>>Total</option>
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

<!-- Orders Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if($orders->count() > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Pedido #</th>
                            <th>Cliente</th>
                            <th>Data</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <a href="<?php echo e(route("admin.orders.show", $order->id)); ?>" class="text-decoration-none">
                                    #<?php echo e($order->order_number); ?>

                                </a>
                            </td>
                            <td><?php echo e($order->user->name); ?></td>
                            <td><?php echo e($order->created_at->format("d/m/Y H:i")); ?></td>
                            <td><strong>R$ <?php echo e(number_format($order->total, 2, ",", ".")); ?></strong></td>
                            <td>
                                <span class="badge bg-<?php echo e($order->status == "pending" ? "warning" : ($order->status == "confirmed" ? "info" : ($order->status == "processing" ? "primary" : ($order->status == "shipped" ? "secondary" : ($order->status == "delivered" ? "success" : "danger"))))); ?>">
                                    <?php echo e(ucfirst($order->status)); ?>

                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo e(route("admin.orders.show", $order->id)); ?>" 
                                       class="btn btn-sm btn-outline-info" 
                                       title="Ver Detalhes">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editStatusModal" 
                                            data-order-id="<?php echo e($order->id); ?>" 
                                            data-current-status="<?php echo e($order->status); ?>"
                                            title="Alterar Status">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                <?php echo e($orders->appends(request()->query())->links()); ?>

            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <h4 class="mt-3">Nenhum pedido encontrado</h4>
                <p class="text-muted">Nenhum pedido corresponde aos filtros.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Edit Status Modal -->
<div class="modal fade" id="editStatusModal" tabindex="-1" aria-labelledby="editStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editStatusModalLabel">Alterar Status do Pedido</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateStatusForm" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field("PUT"); ?>
                <div class="modal-body">
                    <input type="hidden" id="orderIdInput" name="order_id">
                    <div class="mb-3">
                        <label for="statusSelect" class="form-label">Novo Status</label>
                        <select class="form-select" id="statusSelect" name="status">
                            <option value="pending">Pendente</option>
                            <option value="confirmed">Confirmado</option>
                            <option value="processing">Processando</option>
                            <option value="shipped">Enviado</option>
                            <option value="delivered">Entregue</option>
                            <option value="cancelled">Cancelado</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush("scripts"); ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const editStatusModal = document.getElementById("editStatusModal");
        editStatusModal.addEventListener("show.bs.modal", function (event) {
            const button = event.relatedTarget;
            const orderId = button.getAttribute("data-order-id");
            const currentStatus = button.getAttribute("data-current-status");
            
            const modalTitle = editStatusModal.querySelector(".modal-title");
            const orderIdInput = editStatusModal.querySelector("#orderIdInput");
            const statusSelect = editStatusModal.querySelector("#statusSelect");
            const updateStatusForm = editStatusModal.querySelector("#updateStatusForm");

            modalTitle.textContent = `Alterar Status do Pedido #${orderId}`;
            orderIdInput.value = orderId;
            statusSelect.value = currentStatus;
            updateStatusForm.action = `/admin/pedidos/${orderId}/status`;
        });

        document.getElementById("updateStatusForm").addEventListener("submit", function(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            const orderId = formData.get("order_id");
            const status = formData.get("status");

            fetch(form.action, {
                method: "PUT",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").getAttribute("content"),
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, "success");
                    location.reload();
                } else {
                    showNotification(data.message, "error");
                }
            })
            .catch(error => {
                console.error("Erro:", error);
                showNotification("Erro ao atualizar status do pedido", "error");
            });
        });
    });
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make("layouts.admin", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\entreferragens\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>