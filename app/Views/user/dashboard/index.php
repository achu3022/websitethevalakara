<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Welcome, <?= $user['name'] ?></h1>
                <a href="/logout" class="btn btn-outline-danger">Logout</a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Notices Section -->
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recent Notices</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($notices)): ?>
                        <p class="text-muted mb-0">No notices available.</p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($notices as $notice): ?>
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1"><?= $notice['title'] ?></h6>
                                        <small class="text-muted">
                                            <?= date('M d, Y', strtotime($notice['created_at'])) ?>
                                        </small>
                                    </div>
                                    <p class="mb-1 text-truncate" style="max-width: 600px;">
                                        <?= $notice['message'] ?>
                                    </p>
                                    <?php if (!empty($notice['target_branch']) || !empty($notice['target_sub_branch'])): ?>
                                        <small class="text-muted">
                                            <?php if (!empty($notice['target_branch'])): ?>
                                                Branch: <?= $notice['target_branch'] ?>
                                            <?php endif; ?>
                                            <?php if (!empty($notice['target_sub_branch'])): ?>
                                                | Sub-branch: <?= $notice['target_sub_branch'] ?>
                                            <?php endif; ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <a href="/contacts" class="btn btn-primary btn-lg w-100 mb-3">
                                <i class="fas fa-address-book me-2"></i>
                                View Directory
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="/profile" class="btn btn-outline-secondary btn-lg w-100 mb-3">
                                <i class="fas fa-user me-2"></i>
                                My Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>