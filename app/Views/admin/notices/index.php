<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Manage Notices</h1>
                <a href="/admin/notices/create" class="btn btn-primary">Create Notice</a>
            </div>
        </div>
    </div>

    <!-- Search and Filter Form -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search"
                                   value="<?= $search ?>" placeholder="Search notices...">
                        </div>
                        <div class="col-md-3">
                            <label for="target_role" class="form-label">Target Role</label>
                            <select class="form-select" id="target_role" name="target_role">
                                <option value="all" <?= $targetRole === 'all' ? 'selected' : '' ?>>All Roles</option>
                                <option value="normal" <?= $targetRole === 'normal' ? 'selected' : '' ?>>Normal Users</option>
                                <option value="pending" <?= $targetRole === 'pending' ? 'selected' : '' ?>>Pending Users</option>
                                <option value="admin" <?= $targetRole === 'admin' ? 'selected' : '' ?>>Administrators</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="target_branch" class="form-label">Branch</label>
                            <select class="form-select" id="target_branch" name="target_branch">
                                <option value="">All Branches</option>
                                <?php foreach ($branches as $branch): ?>
                                    <option value="<?= $branch['branch'] ?>"
                                            <?= $targetBranch === $branch['branch'] ? 'selected' : '' ?>>
                                        <?= $branch['branch'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Notices Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <?php if (empty($notices)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No notices found</h5>
                            <p class="text-muted">Create your first notice to get started.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Title</th>
                                        <th>Message</th>
                                        <th>Target</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($notices as $notice): ?>
                                        <tr>
                                            <td>
                                                <strong><?= $notice['title'] ?></strong>
                                            </td>
                                            <td>
                                                <span title="<?= $notice['message'] ?>">
                                                    <?= substr($notice['message'], 0, 100) ?>
                                                    <?= strlen($notice['message']) > 100 ? '...' : '' ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($notice['target_role'] === 'all'): ?>
                                                    <span class="badge bg-primary">All Users</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">
                                                        <?= ucfirst($notice['target_role']) ?> Users
                                                    </span>
                                                <?php endif; ?>

                                                <?php if (!empty($notice['target_branch'])): ?>
                                                    <br><small class="text-muted">Branch: <?= $notice['target_branch'] ?></small>
                                                <?php endif; ?>

                                                <?php if (!empty($notice['target_sub_branch'])): ?>
                                                    <br><small class="text-muted">Sub-branch: <?= $notice['target_sub_branch'] ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?= date('M d, Y', strtotime($notice['created_at'])) ?>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="/admin/notices/edit/<?= $notice['id'] ?>"
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <button class="btn btn-sm btn-outline-danger"
                                                            onclick="deleteNotice(<?= $notice['id'] ?>)">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            <?= $pager->links() ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function deleteNotice(noticeId) {
    if (confirm('Are you sure you want to delete this notice?')) {
        fetch(`/admin/notices/delete/${noticeId}`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                '<?= csrf_header() ?>': '<?= csrf_hash() ?>'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch(error => {
            alert('Error deleting notice: ' + error.message);
        });
    }
}
</script>

<?= $this->endSection() ?>