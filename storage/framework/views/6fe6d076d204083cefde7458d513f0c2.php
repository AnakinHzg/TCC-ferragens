<?php $__env->startSection('title', 'Contato'); ?>

<?php $__env->startSection('content'); ?>
<!-- Breadcrumb -->
<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Início</a></li>
            <li class="breadcrumb-item active">Contato</li>
        </ol>
    </nav>
</div>

<!-- Contact Section -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3">Entre em Contato Conosco</h1>
                <p class="lead text-muted">Estamos aqui para ajudar! Envie-nos uma mensagem e responderemos em breve.</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="card shadow-lg">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-4">Envie sua Mensagem</h5>
                        <form id="contactForm" method="POST" action="<?php echo e(route('contact.store')); ?>">
                            <?php echo csrf_field(); ?>
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Nome Completo</label>
                                <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="name" name="name" value="<?php echo e(old('name')); ?>" required>
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="email" name="email" value="<?php echo e(old('email')); ?>" required>
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Telefone (Opcional)</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="(XX) XXXXX-XXXX">
                            </div>

                            <div class="mb-3">
                                <label for="subject" class="form-label">Assunto</label>
                                <input type="text" class="form-control <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="subject" name="subject" value="<?php echo e(old('subject')); ?>" required>
                                <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Mensagem</label>
                                <textarea class="form-control <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="message" name="message" rows="5" required><?php echo e(old('message')); ?></textarea>
                                <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-send me-2"></i>Enviar Mensagem
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="col-lg-4">
                <div class="card shadow-lg mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Informações de Contato</h5>
                        
                        <div class="mb-4">
                            <h6 class="text-primary mb-2">
                                <i class="bi bi-telephone me-2"></i>Telefone
                            </h6>
                            <p class="ms-4">
                                <a href="tel:+551533634455" class="text-decoration-none">
                                    (15) 3363-4455
                                </a>
                            </p>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-primary mb-2">
                                <i class="bi bi-whatsapp me-2"></i>WhatsApp
                            </h6>
                            <p class="ms-4">
                                <a href="https://wa.me/551599672359" target="_blank" class="text-decoration-none">
                                    (15) 99672-2359
                                </a>
                            </p>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-primary mb-2">
                                <i class="bi bi-envelope me-2"></i>Email
                            </h6>
                            <p class="ms-4">
                                <a href="mailto:contato@entreferragens.com.br" class="text-decoration-none">
                                    contato@entreferragens.com.br
                                </a>
                            </p>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-primary mb-2">
                                <i class="bi bi-geo-alt me-2"></i>Endereço
                            </h6>
                            <p class="ms-4">
                                Av. Profa. Célia Lurdes Vercelino, 598<br>
                                Boituva - SP, Brasil
                            </p>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-primary mb-2">
                                <i class="bi bi-clock me-2"></i>Horário de Funcionamento
                            </h6>
                            <p class="ms-4">
                                Segunda a Sexta: 8h - 18h<br>
                                Sábado: 8h - 13h<br>
                                Domingo: Fechado
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="card shadow-lg">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Redes Sociais</h5>
                        <div class="d-flex gap-3 justify-content-center">
                            <a href="https://www.facebook.com/entreferferragens/" target="_blank" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://www.instagram.com/entreferferragens/" target="_blank" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="https://wa.me/551599672359" target="_blank" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3 class="mb-4 text-center">Localização</h3>
                <div id="map" style="height: 400px; width: 100%; border-radius: 8px;"></div>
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
        const map = L.map('map').setView([lat, lng], 17);
        
        // Adicionar o layer de tiles do OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        // Adicionar um marcador no mapa
        L.marker([lat, lng])
            .addTo(map)
            .bindPopup('<b>EntreFerragens</b><br>Av. Profa. Célia Lurdes Vercelino, 598<br>Boituva - SP')
            .openPopup();
    });

    // Manipular envio do formulário
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('<?php echo e(route("contact.store")); ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Mensagem enviada com sucesso! Entraremos em contato em breve.');
                document.getElementById('contactForm').reset();
            } else {
                alert('Erro ao enviar mensagem. Tente novamente.');
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao enviar mensagem. Tente novamente.');
        });
    });
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\entreferragens\resources\views/contact.blade.php ENDPATH**/ ?>