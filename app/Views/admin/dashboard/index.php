<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
    </a>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Pending Users Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Pending Users</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($pendingUsersCount) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
                <a href="<?= site_url('admin/users/pending') ?>" class="stretched-link"></a>
            </div>
        </div>
    </div>

    <!-- Active Users Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Active Users</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($activeUsersCount) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-check fa-2x text-gray-300"></i>
                    </div>
                </div>
                <a href="<?= site_url('admin/users?role=normal') ?>" class="stretched-link"></a>
            </div>
        </div>
    </div>

    <!-- Total Users Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Users</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalUsersCount) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
                <a href="<?= site_url('admin/users') ?>" class="stretched-link"></a>
            </div>
        </div>
    </div>

    <!-- Notices Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Active Notices</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($recentNotices) ?>+</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bullhorn fa-2x text-gray-300"></i>
                    </div>
                </div>
                <a href="<?= site_url('admin/notices') ?>" class="stretched-link"></a>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Recent Notices -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Recent Notices</h6>
                <a href="<?= site_url('admin/notices/create') ?>" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus fa-sm"></i> Add New
                </a>
            </div>
            <div class="card-body">
                <?php if (!empty($recentNotices)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentNotices as $notice): ?>
                            <a href="<?= site_url('admin/notices/edit/' . $notice['id']) ?>" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1"><?= esc($notice['title']) ?></h6>
                                    <small class="text-muted"><?= date('M d, Y', strtotime($notice['created_at'])) ?></small>
                                </div>
                                <p class="mb-1"><?= character_limiter(strip_tags($notice['message']), 80) ?></p>
                                <small class="text-muted">
                                    Target: <?= ucfirst($notice['target_role']) ?>
                                    <?php if ($notice['target_branch']): ?>
                                        | <?= $notice['target_branch'] ?>
                                    <?php endif; ?>
                                </small>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-end mt-2">
                        <a href="<?= site_url('admin/notices') ?>">View All Notices <i class="fas fa-arrow-right"></i></a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-gray-400 mb-3"></i>
                        <p class="text-muted">No notices found. Create your first notice to get started.</p>
                        <a href="<?= site_url('admin/notices/create') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create Notice
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Email Logs -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Recent Email Logs</h6>
                <a href="<?= site_url('admin/email/compose') ?>" class="btn btn-sm btn-primary">
                    <i class="fas fa-paper-plane fa-sm"></i> Compose
                </a>
            </div>
            <div class="card-body">
                <?php if (!empty($recentEmails)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentEmails as $log): ?>
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1"><?= esc($log['subject']) ?></h6>
                                    <small class="text-muted"><?= date('M d, Y', strtotime($log['created_at'])) ?></small>
                                </div>
                                <p class="mb-1"><?= character_limiter(strip_tags($log['body']), 80) ?></p>
                                <small class="text-muted">
                                    Sent to <?= $log['recipients_count'] ?> recipients
                                </small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-end mt-2">
                        <a href="<?= site_url('admin/email/logs') ?>">View All Logs <i class="fas fa-arrow-right"></i></a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-envelope fa-3x text-gray-400 mb-3"></i>
                        <p class="text-muted">No email logs found. Send your first email to get started.</p>
                        <a href="<?= site_url('admin/email/compose') ?>" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Compose Email
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Pending Approvals -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Pending User Approvals</h6>
                <a href="<?= site_url('admin/users/pending') ?>" class="btn btn-sm btn-primary">
                    View All <span class="badge bg-white text-primary ms-1"><?= $pendingUsersCount ?></span>
                </a>
            </div>
            <div class="card-body">
                <?php 
                $pendingUsers = (new \App\Models\UserModel())
                    ->where('role', 'pending')
                    ->orderBy('created_at', 'DESC')
                    ->findAll(5);
                ?>
                
                <?php if (!empty($pendingUsers)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Branch</th>
                                    <th>Registered On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pendingUsers as $user): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar me-2">
                                                    <?= strtoupper(substr($user['firstname'], 0, 1)) ?>
                                                </div>
                                                <div>
                                                    <?= esc($user['firstname'] . ' ' . $user['lastname']) ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= esc($user['email']) ?></td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                <?= $user['branch'] ? esc($user['branch']) : 'N/A' ?>
                                            </span>
                                        </td>
                                        <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-success btn-approve" 
                                                        data-id="<?= $user['id'] ?>"
                                                        data-name="<?= esc($user['firstname'] . ' ' . $user['lastname']) ?>">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                                <button type="button" class="btn btn-danger btn-reject"
                                                        data-id="<?= $user['id'] ?>"
                                                        data-name="<?= esc($user['firstname'] . ' ' . $user['lastname']) ?>">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <p class="text-muted">No pending user approvals at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Handle approve user
    $(document).on('click', '.btn-approve', function() {
        const userId = $(this).data('id');
        const userName = $(this).data('name');
        
        Swal.fire({
            title: 'Approve User',
            html: `Approve <strong>${userName}</strong>?<br><br>
                  <div class="form-group">
                      <label for="password" class="form-label">Set Password (leave blank to generate random)</label>
                      <input type="text" class="form-control" id="userPassword" placeholder="Leave blank to generate random">
                  </div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Approve',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#1cc88a',
            focusConfirm: false,
            preConfirm: () => {
                return {
                    password: document.getElementById('userPassword').value
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const password = result.value.password;
                
                // Show loading
                Swal.fire({
                    title: 'Processing...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Send AJAX request
                $.ajax({
                    url: '<?= site_url('admin/users/approve/') ?>' + userId,
                    type: 'POST',
                    data: {
                        password: password,
                        <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Success!',
                                text: `User ${userName} has been approved` + (password ? ' with the provided password.' : ' with a randomly generated password.'),
                                icon: 'success',
                                showConfirmButton: false,
                                timer: 2000
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', response.error || 'Failed to approve user', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'An error occurred. Please try again.', 'error');
                    }
                });
            }
        });
    });
    
    // Handle reject user
    $(document).on('click', '.btn-reject', function() {
        const userId = $(this).data('id');
        const userName = $(this).data('name');
        
        Swal.fire({
            title: 'Reject User',
            html: `Are you sure you want to reject <strong>${userName}</strong>?<br><br>
                  <div class="form-group">
                      <label for="reason" class="form-label">Reason (optional)</label>
                      <textarea class="form-control" id="rejectReason" rows="2" placeholder="Enter reason for rejection"></textarea>
                  </div>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Reject',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#e74a3b',
            focusConfirm: false,
            preConfirm: () => {
                return {
                    reason: document.getElementById('rejectReason').value
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const reason = result.value.reason;
                
                // Show loading
                Swal.fire({
                    title: 'Processing...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Send AJAX request
                $.ajax({
                    url: '<?= site_url('admin/users/reject/') ?>' + userId,
                    type: 'POST',
                    data: {
                        reason: reason,
                        <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Success!',
                                text: `User ${userName} has been rejected`,
                                icon: 'success',
                                showConfirmButton: false,
                                timer: 2000
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', response.error || 'Failed to reject user', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'An error occurred. Please try again.', 'error');
                    }
                });
            }
        });
    });
</script>
<?= $this->endSection() ?>
