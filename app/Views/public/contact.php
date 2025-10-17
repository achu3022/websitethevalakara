<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Contact Hero Section -->
<section class="py-5" style="background: linear-gradient(135deg, #fff8dc 0%, #ffd700 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center animate-fade-in">
                <h1 class="display-4 fw-bold text-maroon mb-4">
                    <?= lang('Public/Contact.heading') ?>
                </h1>
                <p class="lead text-muted">
                    <?= lang('Public/Contact.description') ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="contact-form animate-fade-in">
                    <h3 class="h2 text-maroon mb-4">
                        <i class="fas fa-envelope text-golden me-3"></i>
                        <?= lang('Public/Contact.form_title') ?? 'Send us a Message' ?>
                    </h3>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="/contact">
                        <?= csrf_field() ?>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-bold">
                                    <?= lang('Public/Contact.form.name') ?> <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control <?= session('validation.name') ? 'is-invalid' : '' ?>"
                                       id="name" name="name"
                                       value="<?= old('name') ?>" required>
                                <div class="invalid-feedback">
                                    <?= session('validation.name') ?>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-bold">
                                    <?= lang('Public/Contact.form.email') ?> <span class="text-danger">*</span>
                                </label>
                                <input type="email"
                                       class="form-control <?= session('validation.email') ? 'is-invalid' : '' ?>"
                                       id="email" name="email"
                                       value="<?= old('email') ?>" required>
                                <div class="invalid-feedback">
                                    <?= session('validation.email') ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-bold">
                                    <?= lang('Public/Contact.form.phone') ?> <span class="text-danger">*</span>
                                </label>
                                <input type="tel"
                                       class="form-control <?= session('validation.phone') ? 'is-invalid' : '' ?>"
                                       id="phone" name="phone"
                                       value="<?= old('phone') ?>" required>
                                <div class="invalid-feedback">
                                    <?= session('validation.phone') ?>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="subject" class="form-label fw-bold">
                                    <?= lang('Public/Contact.form.subject') ?> <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control <?= session('validation.subject') ? 'is-invalid' : '' ?>"
                                       id="subject" name="subject"
                                       value="<?= old('subject') ?>" required>
                                <div class="invalid-feedback">
                                    <?= session('validation.subject') ?>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="message" class="form-label fw-bold">
                                <?= lang('Public/Contact.form.message') ?> <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control <?= session('validation.message') ? 'is-invalid' : '' ?>"
                                      id="message" name="message" rows="5" required><?= old('message') ?></textarea>
                            <div class="invalid-feedback">
                                <?= session('validation.message') ?>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>
                                <?= lang('Public/Contact.form.send') ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="col-lg-4">
                <div class="animate-fade-in">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header text-center" style="background: linear-gradient(135deg, var(--golden-yellow) 0%, var(--maroon) 100%); color: white;">
                            <h5 class="mb-0">
                                <i class="fas fa-address-card me-2"></i>
                                <?= lang('Public/Contact.info.title') ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="feature-icon me-3" style="width: 50px; height: 50px; background: var(--maroon);">
                                        <i class="fas fa-envelope text-golden"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-maroon fw-bold">
                                            <?= lang('Public/Contact.info.email_label') ?>
                                        </h6>
                                        <a href="mailto:<?= lang('Public/Contact.content.email') ?>" class="text-decoration-none">
                                            <?= lang('Public/Contact.content.email') ?>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="feature-icon me-3" style="width: 50px; height: 50px; background: var(--maroon);">
                                        <i class="fas fa-phone text-golden"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-maroon fw-bold">
                                            <?= lang('Public/Contact.info.phone_label') ?>
                                        </h6>
                                        <a href="tel:<?= lang('Public/Contact.content.phone') ?>" class="text-decoration-none">
                                            <?= lang('Public/Contact.content.phone') ?>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex align-items-start mb-2">
                                    <div class="feature-icon me-3" style="width: 50px; height: 50px; background: var(--maroon);">
                                        <i class="fas fa-map-marker-alt text-golden"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-maroon fw-bold">
                                            <?= lang('Public/Contact.info.address_label') ?>
                                        </h6>
                                        <address class="mb-0">
                                            <?= lang('Public/Contact.content.address') ?>
                                        </address>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex align-items-start mb-2">
                                    <div class="feature-icon me-3" style="width: 50px; height: 50px; background: var(--maroon);">
                                        <i class="fas fa-clock text-golden"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-maroon fw-bold">
                                            <?= lang('Public/Contact.info.hours_label') ?>
                                        </h6>
                                        <div class="mb-0">
                                            <?= lang('Public/Contact.content.hours') ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Contact Options -->
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-header text-center" style="background: linear-gradient(135deg, var(--maroon) 0%, var(--golden-yellow) 100%); color: white;">
                            <h5 class="mb-0">
                                <i class="fas fa-comments me-2"></i>
                                Quick Contact
                            </h5>
                        </div>
                        <div class="card-body text-center">
                            <div class="d-grid gap-2">
                                <a href="mailto:<?= lang('Public/Contact.content.email') ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-envelope me-2"></i>Email Us
                                </a>
                                <a href="tel:<?= lang('Public/Contact.content.phone') ?>" class="btn btn-outline-success">
                                    <i class="fas fa-phone me-2"></i>Call Us
                                </a>
                                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', lang('Public/Contact.content.phone')) ?>"
                                   class="btn btn-outline-success" target="_blank">
                                    <i class="fab fa-whatsapp me-2"></i>WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section (Optional) -->
<section class="py-4" style="background: var(--light-golden);">
    <div class="container">
        <div class="animate-fade-in">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <!-- Placeholder for map -->
                    <div style="height: 300px; background: linear-gradient(135deg, var(--golden-yellow) 0%, var(--maroon) 100%);"
                         class="d-flex align-items-center justify-content-center rounded">
                        <div class="text-center text-white">
                            <i class="fas fa-map-marked-alt fa-3x mb-3"></i>
                            <h5>Find Us</h5>
                            <p class="mb-0">Interactive map would be displayed here</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>