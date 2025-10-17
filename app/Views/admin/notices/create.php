<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Create New Notice</h1>
                <a href="/admin/notices" class="btn btn-outline-secondary">Back to Notices</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Notice Details</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="/admin/notices/store">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="title" class="form-label">Title *</label>
                            <input type="text" class="form-control <?= session('validation.title') ? 'is-invalid' : '' ?>"
                                   id="title" name="title" value="<?= old('title') ?>" required>
                            <div class="invalid-feedback">
                                <?= session('validation.title') ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control <?= session('validation.message') ? 'is-invalid' : '' ?>"
                                      id="message" name="message" rows="6" required><?= old('message') ?></textarea>
                            <div class="invalid-feedback">
                                <?= session('validation.message') ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="target_role" class="form-label">Target Role *</label>
                                    <select class="form-select <?= session('validation.target_role') ? 'is-invalid' : '' ?>"
                                            id="target_role" name="target_role" required>
                                        <option value="">Select Target Role</option>
                                        <option value="all" <?= old('target_role') === 'all' ? 'selected' : '' ?>>All Users</option>
                                        <option value="normal" <?= old('target_role') === 'normal' ? 'selected' : '' ?>>Approved Users</option>
                                        <option value="pending" <?= old('target_role') === 'pending' ? 'selected' : '' ?>>Pending Users</option>
                                        <option value="admin" <?= old('target_role') === 'admin' ? 'selected' : '' ?>>Administrators</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        <?= session('validation.target_role') ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="target_branch" class="form-label">Target Branch (Optional)</label>
                                    <select class="form-select" id="target_branch" name="target_branch">
                                        <option value="">All Branches</option>
                                        <?php foreach ($branches as $branch): ?>
                                            <option value="<?= $branch['branch'] ?>"
                                                    <?= old('target_branch') === $branch['branch'] ? 'selected' : '' ?>>
                                                <?= $branch['branch'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="target_sub_branch" class="form-label">Target Sub-Branch (Optional)</label>
                            <select class="form-select" id="target_sub_branch" name="target_sub_branch">
                                <option value="">All Sub-Branches</option>
                                <?php foreach ($subBranches as $subBranch): ?>
                                    <option value="<?= $subBranch['sub_branch'] ?>"
                                            <?= old('target_sub_branch') === $subBranch['sub_branch'] ? 'selected' : '' ?>>
                                        <?= $subBranch['sub_branch'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/admin/notices" class="btn btn-secondary me-md-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Create Notice
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Targeting Help</h5>
                </div>
                <div class="card-body">
                    <h6>Target Role:</h6>
                    <ul class="list-unstyled small">
                        <li><strong>All:</strong> Notice visible to everyone</li>
                        <li><strong>Normal:</strong> Only approved users</li>
                        <li><strong>Pending:</strong> Only users awaiting approval</li>
                        <li><strong>Admin:</strong> Only administrators</li>
                    </ul>

                    <h6 class="mt-3">Branch Targeting:</h6>
                    <p class="small text-muted">
                        Leave branch and sub-branch empty to target all users,
                        or select specific branches to limit visibility.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>