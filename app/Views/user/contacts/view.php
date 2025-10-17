<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Contact Details</h1>
                <a href="/contacts" class="btn btn-outline-primary">Back to Directory</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Contact Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Name:</strong>
                        </div>
                        <div class="col-sm-9">
                            <?= $contact['firstname'] ?> <?= $contact['middlename'] ?> <?= $contact['lastname'] ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Email:</strong>
                        </div>
                        <div class="col-sm-9">
                            <a href="mailto:<?= $contact['email'] ?>" class="btn btn-sm btn-outline-primary me-2">
                                <i class="fas fa-envelope"></i> Send Email
                            </a>
                            <?= $contact['email'] ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>WhatsApp:</strong>
                        </div>
                        <div class="col-sm-9">
                            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $contact['whatsapp_number']) ?>"
                               target="_blank" class="btn btn-sm btn-success me-2">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <?= $contact['whatsapp_number'] ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Contact Number:</strong>
                        </div>
                        <div class="col-sm-9">
                            <a href="tel:<?= $contact['contact_number'] ?>" class="btn btn-sm btn-info me-2">
                                <i class="fas fa-phone"></i> Call
                            </a>
                            <?= $contact['contact_number'] ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Branch:</strong>
                        </div>
                        <div class="col-sm-9">
                            <?= $contact['branch'] ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Sub-Branch:</strong>
                        </div>
                        <div class="col-sm-9">
                            <?= $contact['sub_branch'] ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Address:</strong>
                        </div>
                        <div class="col-sm-9">
                            <?= nl2br($contact['address']) ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Member Since:</strong>
                        </div>
                        <div class="col-sm-9">
                            <?= date('F d, Y', strtotime($contact['created_at'])) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="mailto:<?= $contact['email'] ?>"
                           class="btn btn-outline-primary">
                            <i class="fas fa-envelope me-2"></i>
                            Send Email
                        </a>

                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $contact['whatsapp_number']) ?>"
                           target="_blank" class="btn btn-success">
                            <i class="fab fa-whatsapp me-2"></i>
                            WhatsApp Message
                        </a>

                        <a href="tel:<?= $contact['contact_number'] ?>"
                           class="btn btn-info">
                            <i class="fas fa-phone me-2"></i>
                            Make Call
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>