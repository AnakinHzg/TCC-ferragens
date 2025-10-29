<?php $__env->startSection('title', 'Carrinho de Compras'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Início</a></li>
            <li class="breadcrumb-item active">Carrinho</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Carrinho de Compras</h2>
        </div>
    </div>

    <div id="cart-content">
        <!-- O conteúdo será carregado via JavaScript -->
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Carregando...</span>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    let cartItems = [];

    // Carregar itens do carrinho
    function loadCart() {
        fetch('<?php echo e(route("cart.index")); ?>', {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            cartItems = data.items || [];
            renderCart();
        })
        .catch(error => {
            console.error('Erro ao carregar carrinho:', error);
            renderEmptyCart();
        });
    }

    // Renderizar carrinho
    function renderCart() {
        const cartContent = document.getElementById('cart-content');
        
        if (cartItems.length === 0) {
            renderEmptyCart();
            return;
        }

        const total = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);

        cartContent.innerHTML = `
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Itens do Carrinho</h5>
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
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${cartItems.map(item => `
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="${item.product.image ? '/storage/' + item.product.image : 'https://images.unsplash.com/photo-1572981779307-38b8cabb2407?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80'}" 
                                                             alt="${item.product.name}" 
                                                             class="me-3 rounded" 
                                                             style="width: 60px; height: 60px; object-fit: cover;">
                                                        <div>
                                                            <h6 class="mb-0">${item.product.name}</h6>
                                                            <small class="text-muted">SKU: ${item.product.sku}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle">
                                                    <span class="price">R$ ${formatPrice(item.price)}</span>
                                                </td>
                                                <td class="align-middle">
                                                    <div class="input-group" style="width: 120px;">
                                                        <button class="btn btn-outline-secondary btn-sm" type="button" 
                                                                onclick="updateQuantity(${item.id}, ${item.quantity - 1})">
                                                            <i class="bi bi-dash"></i>
                                                        </button>
                                                        <input type="number" class="form-control form-control-sm text-center" 
                                                               value="${item.quantity}" min="1" max="${item.product.stock}"
                                                               onchange="updateQuantity(${item.id}, this.value)">
                                                        <button class="btn btn-outline-secondary btn-sm" type="button" 
                                                                onclick="updateQuantity(${item.id}, ${item.quantity + 1})"
                                                                ${item.quantity >= item.product.stock ? 'disabled' : ''}>
                                                            <i class="bi bi-plus"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td class="align-middle">
                                                    <strong class="price">R$ ${formatPrice(item.price * item.quantity)}</strong>
                                                </td>
                                                <td class="align-middle">
                                                    <button class="btn btn-outline-danger btn-sm" 
                                                            onclick="removeItem(${item.id})"
                                                            title="Remover item">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                </div>
                
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Resumo do Pedido</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span class="price">R$ ${formatPrice(total)}</span>
                            </div>
                            
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong class="price h5">R$ ${formatPrice(total)}</strong>
                            </div>
                            
                            <a href="<?php echo e(route('orders.checkout')); ?>" class="btn btn-primary w-100 btn-lg">
                                agendar
                            </a>
                            
                            
                        </div>
                    </div>
                    
                    
                </div>
            </div>
        `;
    }

    // Renderizar carrinho vazio
    function renderEmptyCart() {
        const cartContent = document.getElementById('cart-content');
        cartContent.innerHTML = `
            <div class="text-center py-5">
                <i class="bi bi-cart-x display-1 text-muted"></i>
                <h3 class="mt-3">Seu carrinho está vazio</h3>
                <p class="text-muted mb-4">Adicione produtos ao seu carrinho para continuar</p>
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary btn-lg">
                    <i class="bi bi-shop me-2"></i>Ver Produtos
                </a>
            </div>
        `;
    }

    // Atualizar quantidade
    function updateQuantity(itemId, newQuantity) {
        if (newQuantity < 1) {
            removeItem(itemId);
            return;
        }

        fetch(`/carrinho/${itemId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ quantity: newQuantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadCart();
                updateCartCount();
                showNotification('Quantidade atualizada', 'success');
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            showNotification('Erro ao atualizar quantidade', 'error');
        });
    }

    // Remover item
    function removeItem(itemId) {
        if (!confirm('Tem certeza que deseja remover este item?')) {
            return;
        }

        fetch(`/carrinho/${itemId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadCart();
                updateCartCount();
                showNotification('Item removido do carrinho', 'success');
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            showNotification('Erro ao remover item', 'error');
        });
    }

    // Limpar carrinho
    function clearCart() {
        if (!confirm('Tem certeza que deseja limpar todo o carrinho?')) {
            return;
        }

        fetch('/carrinho', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadCart();
                updateCartCount();
                showNotification('Carrinho limpo', 'success');
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            showNotification('Erro ao limpar carrinho', 'error');
        });
    }

    // Formatar preço
    function formatPrice(price) {
        return parseFloat(price).toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    // Carregar carrinho ao inicializar a página
    document.addEventListener('DOMContentLoaded', loadCart);
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\entreferragens\resources\views/cart/index.blade.php ENDPATH**/ ?>