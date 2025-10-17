<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <?= $user ? 'Edit User' : 'Add New User' ?>
    </h1>
    <a href="<?= site_url('admin/users') ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Users
    </a>
</div>

<!-- Content Row -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <?= $user ? 'Edit User Details' : 'Create New User' ?>
                </h6>
            </div>
            <div class="card-body">
                <form id="userForm" method="post" action="<?= $user ? site_url('admin/users/update/' . $user['id']) : site_url('admin/users/store') ?>">
                    <?= csrf_field() ?>
                    <?php if ($user): ?>
                        <input type="hidden" name="_method" value="PUT">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="firstname" class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?= (session('errors.firstname') ? 'is-invalid' : '') ?>" 
                                       id="firstname" name="firstname" 
                                       value="<?= old('firstname', $user['firstname'] ?? '') ?>" required>
                                <?php if (session('errors.firstname')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.firstname') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lastname" class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?= (session('errors.lastname') ? 'is-invalid' : '') ?>" 
                                       id="lastname" name="lastname" 
                                       value="<?= old('lastname', $user['lastname'] ?? '') ?>" required>
                                <?php if (session('errors.lastname')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.lastname') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control <?= (session('errors.email') ? 'is-invalid' : '') ?>" 
                                       id="email" name="email" 
                                       value="<?= old('email', $user['email'] ?? '') ?>" required 
                                       <?= $user ? 'readonly' : '' ?>>
                                <?php if (session('errors.email')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.email') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                                <select class="form-select <?= (session('errors.role') ? 'is-invalid' : '') ?>" 
                                        id="role" name="role" required>
                                    <option value="" disabled <?= !$user ? 'selected' : '' ?>>Select Role</option>
                                    <option value="admin" <?= old('role', $user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="normal" <?= old('role', $user['role'] ?? '') === 'normal' ? 'selected' : '' ?>>Normal User</option>
                                    <?php if (!$user): ?>
                                        <option value="pending" <?= old('role') === 'pending' ? 'selected' : '' ?>>Pending Approval</option>
                                    <?php endif; ?>
                                </select>
                                <?php if (session('errors.role')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.role') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (!$user): ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" class="form-control <?= (session('errors.password') ? 'is-invalid' : '') ?>" 
                                               id="password" name="password" required>
                                        <button class="btn btn-outline-secondary toggle-password" type="button">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <?php if (session('errors.password')): ?>
                                            <div class="invalid-feedback">
                                                <?= session('errors.password') ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="form-text">Minimum 6 characters</div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password_confirm" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" 
                                               id="password_confirm" name="password_confirm" required>
                                        <button class="btn btn-outline-secondary toggle-password" type="button">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="contact_number" class="form-label">Contact Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control <?= (session('errors.contact_number') ? 'is-invalid' : '') ?>" 
                                       id="contact_number" name="contact_number" 
                                       value="<?= old('contact_number', $user['contact_number'] ?? '') ?>" required>
                                <?php if (session('errors.contact_number')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.contact_number') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="whatsapp_number" class="form-label">WhatsApp Number</label>
                                <input type="tel" class="form-control <?= (session('errors.whatsapp_number') ? 'is-invalid' : '') ?>" 
                                       id="whatsapp_number" name="whatsapp_number" 
                                       value="<?= old('whatsapp_number', $user['whatsapp_number'] ?? '') ?>">
                                <?php if (session('errors.whatsapp_number')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.whatsapp_number') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="branch" class="form-label">Branch <span class="text-danger">*</span></label>
                                <select class="form-select <?= (session('errors.branch') ? 'is-invalid' : '') ?>" 
                                        id="branch" name="branch" required>
                                    <option value="" disabled selected>Select Branch</option>
                                    <?php foreach ($branches as $branch): ?>
                                        <option value="<?= $branch['branch'] ?>" 
                                            <?= old('branch', $user['branch'] ?? '') === $branch['branch'] ? 'selected' : '' ?>>
                                            <?= $branch['branch'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (session('errors.branch')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.branch') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sub_branch" class="form-label">Sub Branch</label>
                                <select class="form-select <?= (session('errors.sub_branch') ? 'is-invalid' : '') ?>" 
                                        id="sub_branch" name="sub_branch">
                                    <option value="" selected>Select Sub Branch</option>
                                    <?php foreach ($subBranches as $subBranch): ?>
                                        <?php if ($subBranch['sub_branch']): ?>
                                            <option value="<?= $subBranch['sub_branch'] ?>" 
                                                <?= old('sub_branch', $user['sub_branch'] ?? '') === $subBranch['sub_branch'] ? 'selected' : '' ?>>
                                                <?= $subBranch['sub_branch'] ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (session('errors.sub_branch')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.sub_branch') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control <?= (session('errors.address') ? 'is-invalid' : '') ?>" 
                                  id="address" name="address" rows="2"><?= old('address', $user['address'] ?? '') ?></textarea>
                        <?php if (session('errors.address')): ?>
                            <div class="invalid-feedback">
                                <?= session('errors.address') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="<?= site_url('admin/users') ?>" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> <?= $user ? 'Update User' : 'Create User' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        // Toggle password visibility
        $('.toggle-password').on('click', function() {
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
        
        // Dynamic sub-branches based on branch selection
        $('#branch').on('change', function() {
            const branch = $(this).val();
            const subBranchSelect = $('#sub_branch');
            
            // Clear existing options
            subBranchSelect.html('<option value="" selected>Loading sub-branches...</option>');
            
            // Fetch sub-branches via AJAX
            if (branch) {
                $.ajax({
                    url: '<?= site_url('api/branches/') ?>' + encodeURIComponent(branch) + '/sub-branches',
                    method: 'GET',
                    success: function(response) {
                        let options = '<option value="" selected>Select Sub Branch</option>';
                        
                        if (response.length > 0) {
                            response.forEach(function(subBranch) {
                                if (subBranch.sub_branch) {
                                    options += `<option value="${subBranch.sub_branch}">${subBranch.sub_branch}</option>`;
                                }
                            });
                        } else {
                            options = '<option value="" selected>No sub-branches found</option>';
                        }
                        
                        subBranchSelect.html(options);
                        
                        // If there's a previously selected sub-branch, try to select it
                        const selectedSubBranch = '<?= old('sub_branch', $user['sub_branch'] ?? '') ?>';
                        if (selectedSubBranch) {
                            subBranchSelect.val(selectedSubBranch);
                        }
                    },
                    error: function() {
                        subBranchSelect.html('<option value="" selected>Error loading sub-branches</option>');
                    }
                });
            } else {
                subBranchSelect.html('<option value="" selected>Select Sub Branch</option>');
            }
        });
        
        // Trigger change event on page load if branch is already selected
        <?php if (old('branch', $user['branch'] ?? '')): ?>
            $('#branch').trigger('change');
        <?php endif; ?>
        
        // Form validation
        $('#userForm').on('submit', function(e) {
            const password = $('#password').val();
            const confirmPassword = $('#password_confirm').val();
            
            // Only validate password if it's a new user or password field is not empty
            if (!<?= $user ? 'false' : 'true' ?> || password !== '') {
                if (password.length < 6) {
                    e.preventDefault();
                    Swal.fire('Error', 'Password must be at least 6 characters long', 'error');
                    return false;
                }
                
                if (password !== confirmPassword) {
                    e.preventDefault();
                    Swal.fire('Error', 'Passwords do not match', 'error');
                    return false;
                }
            }
            
            return true;
        });
    });
</script>
<?= $this->endSection() ?>
