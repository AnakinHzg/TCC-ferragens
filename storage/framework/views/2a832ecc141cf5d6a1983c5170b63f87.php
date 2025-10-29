<?php $__env->startSection("title", "Gerenciar Usuários"); ?>
<?php $__env->startSection("page-title", "Usuários"); ?>

<?php $__env->startSection("content"); ?>
<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Gerenciar Usuários</h4>
        <p class="text-muted mb-0"><?php echo e($users->total()); ?> usuários encontrados</p>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route("admin.users.index")); ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="search" class="form-label">Buscar</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="<?php echo e(request("search")); ?>" placeholder="Nome ou Email">
                </div>
                <div class="col-md-4">
                    <label for="role" class="form-label">Função</label>
                    <select class="form-select" id="role" name="role">
                        <option value="">Todos</option>
                        <option value="admin" <?php echo e(request("role") == "admin" ? "selected" : ""); ?>>Administrador</option>
                        <option value="customer" <?php echo e(request("role") == "customer" ? "selected" : ""); ?>>Cliente</option>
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

<!-- Users Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if($users->count() > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Função</th>
                            <th>Registro</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($user->id); ?></td>
                            <td><?php echo e($user->name); ?></td>
                            <td><?php echo e($user->email); ?></td>
                            <td>
                                <span class="badge bg-<?php echo e($user->is_admin ? "primary" : "secondary"); ?>">
                                    <?php echo e($user->is_admin ? "Administrador" : "Cliente"); ?>

                                </span>
                            </td>
                            <td><?php echo e($user->created_at->format("d/m/Y H:i")); ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-danger delete-user-btn" 
                                            data-user-id="<?php echo e($user->id); ?>"
                                            title="Excluir Usuário">
                                        <i class="bi bi-trash"></i>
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
                <?php echo e($users->appends(request()->query())->links()); ?>

            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-people display-1 text-muted"></i>
                <h4 class="mt-3">Nenhum usuário encontrado</h4>
                <p class="text-muted">Nenhum usuário corresponde aos filtros.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush("scripts"); ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".delete-user-btn").forEach(button => {
            button.addEventListener("click", function() {
                const userId = this.getAttribute("data-user-id");
                if (confirm("Tem certeza que deseja excluir este usuário?")) {
                    fetch(`/admin/users/${userId}`, {
                        method: "DELETE",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").getAttribute("content"),
                            "Content-Type": "application/json",
                            "Accept": "application/json"
                        }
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
                        showNotification("Erro ao excluir usuário", "error");
                    });
                }
            });
        });
    });
</script>
<?php $__env->stopPush(); ?>



<?php echo $__env->make("layouts.admin", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\entreferragens\resources\views/admin/users/index.blade.php ENDPATH**/ ?>