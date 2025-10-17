<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <?php if ($role === 'pending'): ?>
            Pending User Approvals
        <?php else: ?>
            User Management
        <?php endif; ?>
    </h1>
    <a href="<?= site_url('admin/users/create') ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-user-plus fa-sm text-white-50"></i> Add New User
    </a>
</div>

<!-- Content Row -->
<div class="row">
    <div class="col-12">
        <!-- Filter Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Filter Users</h6>
                <button class="btn btn-sm btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="true" aria-controls="filterCollapse">
                    <i class="fas fa-filter"></i>
                </button>
            </div>
            <div class="collapse show" id="filterCollapse">
                <div class="card-body">
                    <form method="get" action="<?= site_url('admin/users') ?>" class="row g-3">
                        <div class="col-md-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" onchange="this.form.submit()">
                                <option value="all" <?= ($role === 'all') ? 'selected' : '' ?>>All Users</option>
                                <option value="admin" <?= ($role === 'admin') ? 'selected' : '' ?>>Admin</option>
                                <option value="normal" <?= ($role === 'normal') ? 'selected' : '' ?>>Normal Users</option>
                                <option value="pending" <?= ($role === 'pending') ? 'selected' : '' ?>>Pending Approval</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="branch" class="form-label">Branch</label>
                            <select class="form-select" id="branch" name="branch" onchange="this.form.submit()">
                                <option value="">All Branches</option>
                                <?php foreach ($branches as $branch): ?>
                                    <option value="<?= $branch['branch'] ?>" <?= ($selectedBranch === $branch['branch']) ? 'selected' : '' ?>><?= $branch['branch'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="search" class="form-label">Search</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="search" name="search" placeholder="Search by name, email, or phone" value="<?= $search ?>">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <a href="<?= site_url('admin/users') ?>" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Users Table Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">
                    <?php if ($role === 'pending'): ?>
                        Pending Users
                    <?php elseif ($role === 'admin'): ?>
                        Admin Users
                    <?php elseif ($role === 'normal'): ?>
                        Active Users
                    <?php else: ?>
                        All Users
                    <?php endif; ?>
                    <span class="badge bg-primary rounded-pill ms-2"><?= $pager->getTotal() ?></span>
                </h6>
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
                        <a class="dropdown-item" href="#"><i class="fas fa-file-export fa-sm fa-fw me-2 text-gray-400"></i> Export</a>
                        <a class="dropdown-item" href="#"><i class="fas fa-print fa-sm fa-fw me-2 text-gray-400"></i> Print</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#"><i class="fas fa-cog fa-sm fa-fw me-2 text-gray-400"></i> Settings</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($users)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="usersTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="40">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="selectAll">
                                        </div>
                                    </th>
                                    <th>Name</th>
                                    <th>Contact</th>
                                    <th>Branch</th>
                                    <th>Status</th>
                                    <th>Last Login</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input user-checkbox" type="checkbox" value="<?= $user['id'] ?>">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar me-3">
                                                    <?= strtoupper(substr($user['firstname'], 0, 1)) ?>
                                                </div>
                                                <div>
                                                    <div class="fw-bold"><?= esc($user['firstname'] . ' ' . $user['lastname']) ?></div>
                                                    <div class="text-muted small"><?= esc($user['email']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-nowrap">
                                                <i class="fas fa-phone fa-fw me-1 text-muted"></i> <?= $user['contact_number'] ?: 'N/A' ?><br>
                                                <i class="fab fa-whatsapp fa-fw me-1 text-muted"></i> <?= $user['whatsapp_number'] ?: 'N/A' ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-nowrap">
                                                <div class="mb-1">
                                                    <span class="badge bg-light text-dark"><?= $user['branch'] ?: 'N/A' ?></span>
                                                </div>
                                                <div>
                                                    <small class="text-muted"><?= $user['sub_branch'] ?: 'N/A' ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($user['role'] === 'admin'): ?>
                                                <span class="badge bg-danger">Admin</span>
                                            <?php elseif ($user['role'] === 'normal'): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            <?php endif; ?>
                                            
                                            <?php if ($user['last_login']): ?>
                                                <div class="small text-muted mt-1">
                                                    Last seen: <?= date('M d, Y', strtotime($user['last_login'])) ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="small text-muted mt-1">Never logged in</div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= $user['last_login'] ? date('M d, Y h:i A', strtotime($user['last_login'])) : 'Never' ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= site_url('admin/users/view/' . $user['id']) ?>" class="btn btn-info" data-bs-toggle="tooltip" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?= site_url('admin/users/edit/' . $user['id']) ?>" class="btn btn-primary" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <?php if ($user['role'] !== 'admin'): ?>
                                                    <button type="button" class="btn btn-warning btn-set-password" data-id="<?= $user['id'] ?>" data-name="<?= esc($user['firstname'] . ' ' . $user['lastname']) ?>" data-bs-toggle="tooltip" title="Set Password">
                                                        <i class="fas fa-key"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <button type="button" class="btn btn-danger btn-delete" data-id="<?= $user['id'] ?>" data-name="<?= esc($user['firstname'] . ' ' . $user['lastname']) ?>" data-bs-toggle="tooltip" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                            
                                            <?php if ($user['role'] === 'pending'): ?>
                                                <div class="mt-2">
                                                    <button type="button" class="btn btn-sm btn-success btn-approve" data-id="<?= $user['id'] ?>" data-name="<?= esc($user['firstname'] . ' ' . $user['lastname']) ?>">
                                                        <i class="fas fa-check"></i> Approve
                                                    </button>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($pager->getPageCount() > 1): ?>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing <?= $pager->getCurrentPageFirstItem() ?> to <?= $pager->getCurrentPageLastItem() ?> of <?= $pager->getTotal() ?> entries
                            </div>
                            <div>
                                <nav aria-label="Page navigation">
                                    <?= $pager->links('default', 'pagination') ?>
                                </nav>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-4x text-muted mb-3"></i>
                        <h5>No users found</h5>
                        <p class="text-muted">
                            <?php if ($role === 'pending'): ?>
                                There are no pending user approvals at the moment.
                            <?php elseif ($role === 'admin'): ?>
                                No admin users found.
                            <?php elseif ($search): ?>
                                No users match your search criteria.
                            <?php else: ?>
                                No users found. <a href="<?= site_url('admin/users/create') ?>">Add a new user</a> to get started.
                            <?php endif; ?>
                        </p>
                        <?php if ($search): ?>
                            <a href="<?= site_url('admin/users') ?>" class="btn btn-primary">
                                <i class="fas fa-arrow-left me-1"></i> Back to all users
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($users)): ?>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAllBottom">
                            <label class="form-check-label" for="selectAllBottom">
                                Select all <span class="selected-count">0</span> users
                            </label>
                        </div>
                        <div>
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    With selected
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="#" id="bulkApprove"><i class="fas fa-check me-2"></i>Approve</a></li>
                                    <li><a class="dropdown-item" href="#" id="bulkDelete"><i class="fas fa-trash me-2"></i>Delete</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-envelope me-2"></i>Send message</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Set Password Modal -->
<div class="modal fade" id="setPasswordModal" tabindex="-1" aria-labelledby="setPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="setPasswordModalLabel">Set Password for <span id="userFullName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="setPasswordForm" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="newPassword" class="form-label">New Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="newPassword" name="password" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Minimum 6 characters</div>
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirmPassword" name="password_confirm" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        // Initialize DataTable
        const table = $('#usersTable').DataTable({
            columnDefs: [
                { orderable: false, targets: [0, 6] } // Disable sorting for checkbox and actions columns
            ],
            order: [[1, 'asc']], // Default sort by name
            pageLength: <?= $perPage ?: 10 ?>
        });
        
        // Toggle password visibility
        $(document).on('click', '.toggle-password', function() {
            const input = $(this).siblings('input');
            const icon = $(this).find('i');
            
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
        
        // Select all checkboxes
        $('#selectAll, #selectAllBottom').on('change', function() {
            const isChecked = $(this).prop('checked');
            $('.user-checkbox').prop('checked', isChecked);
            updateSelectedCount();
        });
        
        // Update select all checkbox when individual checkboxes change
        $(document).on('change', '.user-checkbox', function() {
            updateSelectedCount();
            const allChecked = $('.user-checkbox:checked').length === $('.user-checkbox').length;
            $('#selectAll, #selectAllBottom').prop('checked', allChecked);
        });
        
        // Update selected count
        function updateSelectedCount() {
            const count = $('.user-checkbox:checked').length;
            $('.selected-count').text(count);
        }
        
        // Set password modal
        $(document).on('click', '.btn-set-password', function() {
            const userId = $(this).data('id');
            const userName = $(this).data('name');
            
            $('#userFullName').text(userName);
            $('#setPasswordForm').attr('action', `<?= site_url('admin/users/') ?>${userId}/password`);
            $('#setPasswordModal').modal('show');
        });
        
        // Delete user
        $(document).on('click', '.btn-delete', function() {
            const userId = $(this).data('id');
            const userName = $(this).data('name');
            
            Swal.fire({
                title: 'Delete User',
                html: `Are you sure you want to delete <strong>${userName}</strong>?<br>This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                confirmButtonColor: '#e74a3b',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit delete form
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `<?= site_url('admin/users/delete/') ?>${userId}`;
                    
                    const csrfField = document.createElement('input');
                    csrfField.type = 'hidden';
                    csrfField.name = '<?= csrf_token() ?>';
                    csrfField.value = '<?= csrf_hash() ?>';
                    
                    const methodField = document.createElement('input');
                    methodField.type = 'hidden';
                    methodField.name = '_method';
                    methodField.value = 'DELETE';
                    
                    form.appendChild(csrfField);
                    form.appendChild(methodField);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
        
        // Approve user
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
                        url: `<?= site_url('admin/users/approve/') ?>${userId}`,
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
        
        // Bulk actions
        $('#bulkApprove').on('click', function(e) {
            e.preventDefault();
            const selectedIds = [];
            $('.user-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });
            
            if (selectedIds.length === 0) {
                Swal.fire('Error', 'Please select at least one user', 'error');
                return;
            }
            
            Swal.fire({
                title: 'Approve Selected Users',
                html: `Approve ${selectedIds.length} selected user(s)?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Approve',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#1cc88a',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return fetch(`<?= site_url('admin/users/bulk-approve') ?>`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                        },
                        body: JSON.stringify({ ids: selectedIds })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            throw new Error(data.message || 'Failed to approve users');
                        }
                        return data;
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error}`);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire(
                        'Success!',
                        `Successfully approved ${selectedIds.length} user(s).`,
                        'success'
                    ).then(() => {
                        location.reload();
                    });
                }
            });
        });
        
        $('#bulkDelete').on('click', function(e) {
            e.preventDefault();
            const selectedIds = [];
            $('.user-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });
            
            if (selectedIds.length === 0) {
                Swal.fire('Error', 'Please select at least one user', 'error');
                return;
            }
            
            Swal.fire({
                title: 'Delete Selected Users',
                html: `Are you sure you want to delete ${selectedIds.length} selected user(s)?<br>This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#e74a3b',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return fetch(`<?= site_url('admin/users/bulk-delete') ?>`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                        },
                        body: JSON.stringify({ 
                            ids: selectedIds,
                            _method: 'DELETE'
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            throw new Error(data.message || 'Failed to delete users');
                        }
                        return data;
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error}`);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire(
                        'Deleted!',
                        `Successfully deleted ${selectedIds.length} user(s).`,
                        'success'
                    ).then(() => {
                        location.reload();
                    });
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>
