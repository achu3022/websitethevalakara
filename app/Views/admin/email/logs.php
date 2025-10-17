<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Email Logs</h1>
                <a href="/admin/email/compose" class="btn btn-primary">Compose Email</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recent Email Campaigns</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($logs)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No emails sent yet</h5>
                            <p class="text-muted">Your email history will appear here.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Subject</th>
                                        <th>Recipients</th>
                                        <th>Filters</th>
                                        <th>Sent Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($logs as $log): ?>
                                        <tr>
                                            <td>
                                                <strong><?= $log['subject'] ?></strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <?= $log['recipients_count'] ?> recipients
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                $filters = json_decode($log['filters'], true);
                                                if ($filters):
                                                ?>
                                                    <?php if (!empty($filters['role']) && $filters['role'] !== 'all'): ?>
                                                        <span class="badge bg-secondary me-1">
                                                            Role: <?= ucfirst($filters['role']) ?>
                                                        </span>
                                                    <?php endif; ?>
                                                    <?php if (!empty($filters['branch'])): ?>
                                                        <span class="badge bg-info me-1">
                                                            Branch: <?= $filters['branch'] ?>
                                                        </span>
                                                    <?php endif; ?>
                                                    <?php if (!empty($filters['sub_branch'])): ?>
                                                        <span class="badge bg-success me-1">
                                                            Sub-branch: <?= $filters['sub_branch'] ?>
                                                        </span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">No filters</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?= date('M d, Y H:i', strtotime($log['created_at'])) ?>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary"
                                                        onclick="viewEmailDetails(<?= $log['id'] ?>)">
                                                    <i class="fas fa-eye"></i> Details
                                                </button>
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

<!-- Email Details Modal -->
<div class="modal fade" id="emailDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Email Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="emailDetailsContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
function viewEmailDetails(logId) {
    // In a real application, you would make an AJAX call to get email details
    // For now, we'll show a placeholder
    document.getElementById('emailDetailsContent').innerHTML = `
        <p><strong>Email Log ID:</strong> ${logId}</p>
        <p>This would show the full email content, recipient list, and delivery status.</p>
        <p>In a production environment, you might want to store the actual email content and delivery status for detailed reporting.</p>
    `;

    new bootstrap.Modal(document.getElementById('emailDetailsModal')).show();
}
</script>

<?= $this->endSection() ?>