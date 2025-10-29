<?php $__env->startSection('title', 'Finalizar Compra'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Início</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('cart.index')); ?>">Carrinho</a></li>
            <li class="breadcrumb-item active">Checkout</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Finalizar Compra</h2>
        </div>
    </div>

    <div class="row">
            <!-- Mensagem informativa -->
            <div class="col-12 mb-4">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Para finalizar seu pedido, entre em contato conosco para combinar os detalhes da entrega e pagamento.
                </div>
            </div>
            
            <!-- Resumo do pedido -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-cart-check me-2"></i>Resumo do Pedido
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nome Completo *</label>
                                <input type="text" class="form-control" id="name" name="shipping_address[name]" 
                                       value="<?php echo e(Auth::user()->name); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Telefone *</label>
                                <input type="tel" class="form-control" id="phone" name="shipping_address[phone]" required>
                            </div>
                           
                            <div class="col-md-6">
                            
                            </div>
                            <div class="col-md-3">
                               
                            </div>
                            <div class="col-md-3">
                                
                            </div>
                        </div>
                    </div>
                </div>

               

            <!-- Resumo do pedido -->
            <div class="col-lg-4">
                

                <!-- Botões -->
                <div class="d-grid gap-2 mt-3">
                    <a href="<?php echo e(route('contact')); ?>" class="btn btn-primary btn-lg">
                        <i class="bi bi-chat-dots me-2"></i>Entre em Contato
                    </a>
                    <a href="<?php echo e(route('cart.index')); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Voltar ao Carrinho
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Carregar e exibir o resumo do carrinho
    document.addEventListener('DOMContentLoaded', function() {
        fetch('<?php echo e(route("cart.index")); ?>', {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.items && data.items.length > 0) {
                const total = data.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                document.getElementById('cart-total').textContent = `R$ ${total.toFixed(2)}`;
            }
        })
        .catch(error => {
            console.error('Erro ao carregar resumo:', error);
            document.getElementById('order-summary').innerHTML = `
                <div class="alert alert-danger">
                    Erro ao carregar resumo do pedido
                </div>
            `;
        });
    }

    // Renderizar resumo do pedido
    function renderOrderSummary() {
        const orderSummary = document.getElementById('order-summary');
        
        if (cartItems.length === 0) {
            orderSummary.innerHTML = `
                <div class="alert alert-warning">
                    Seu carrinho está vazio
                </div>
            `;
            document.getElementById('finishOrderBtn').disabled = true;
            return;
        }

        orderTotal = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);

        orderSummary.innerHTML = `
            <div class="order-items mb-3">
                ${cartItems.map(item => `
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="flex-grow-1">
                            <h6 class="mb-0 small">${item.product.name}</h6>
                            <small class="text-muted">Qtd: ${item.quantity}</small>
                        </div>
                        <span class="price small">R$ ${formatPrice(item.price * item.quantity)}</span>
                    </div>
                `).join('')}
            </div>
            
            <hr>
            
            <div class="d-flex justify-content-between mb-2">
                <span>Subtotal:</span>
                <span class="price">R$ ${formatPrice(orderTotal)}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Frete:</span>
                <span class="text-success">Grátis</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
                <strong>Total:</strong>
                <strong class="price h5">R$ ${formatPrice(orderTotal)}</strong>
            </div>
        `;
    }

    // Formatar preço
    function formatPrice(price) {
        return parseFloat(price).toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    // Máscara para CEP
    document.getElementById('zip_code').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 5) {
            value = value.replace(/^(\d{5})(\d)/, '$1-$2');
        }
        e.target.value = value;
    });

    // Formulário de checkout
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('finishOrderBtn');
        const originalText = submitBtn.innerHTML;
        
        // Desabilitar botão e mostrar loading
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Pedido Agendado...';
        
        const formData = new FormData(this);
        const data = {};
        
        // Converter FormData para objeto
        for (let [key, value] of formData.entries()) {
            if (key.includes('[')) {
                // Lidar com campos aninhados como shipping_address[name]
                const matches = key.match(/^(.+)\[(.+)\]$/);
                if (matches) {
                    const parentKey = matches[1];
                    const childKey = matches[2];
                    if (!data[parentKey]) {
                        data[parentKey] = {};
                    }
                    data[parentKey][childKey] = value;
                }
            } else {
                data[key] = value;
            }
        }
        
        fetch('<?php echo e(route("orders.store")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (response.redirected) {
                window.location.href = response.url;
                return;
            }
            return response.json();
        })
        .then(data => {
            if (!data) return; // Se foi redirecionado, não faz nada
            if (data.success) {
                window.location.href = '<?php echo e(route("orders.confirmation")); ?>';
            } else {
                showNotification(data.message, 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            showNotification('Erro ao processar pedido', 'error');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    });

    // Carregar resumo ao inicializar
    document.addEventListener('DOMContentLoaded', loadOrderSummary);
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\entreferragens\resources\views/orders/checkout.blade.php ENDPATH**/ ?>