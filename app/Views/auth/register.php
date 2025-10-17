<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="auth-container">
    <div class="auth-logo">
        <h2 class="text-primary">Family Directory</h2>
        <p class="text-muted">Create a new account</p>
    </div>
    
    <div class="card">
        <div class="card-header text-center">
            <h4>Register</h4>
        </div>
        <div class="card-body p-4">
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>
            
            <form action="<?= site_url('register') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="firstname" class="form-label">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= ($validation->hasError('firstname')) ? 'is-invalid' : '' ?>" 
                               id="firstname" name="firstname" value="<?= old('firstname') ?>" required>
                        <div class="invalid-feedback">
                            <?= $validation->getError('firstname') ?>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="middlename" class="form-label">Middle Name</label>
                        <input type="text" class="form-control" id="middlename" name="middlename" value="<?= old('middlename') ?>">
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="lastname" class="form-label">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= ($validation->hasError('lastname')) ? 'is-invalid' : '' ?>" 
                               id="lastname" name="lastname" value="<?= old('lastname') ?>" required>
                        <div class="invalid-feedback">
                            <?= $validation->getError('lastname') ?>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control <?= ($validation->hasError('email')) ? 'is-invalid' : '' ?>" 
                               id="email" name="email" value="<?= old('email') ?>" required>
                        <div class="invalid-feedback">
                            <?= $validation->getError('email') ?>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control <?= ($validation->hasError('password')) ? 'is-invalid' : '' ?>" 
                                   id="password" name="password" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                <i class="fas fa-eye"></i>
                            </button>
                            <div class="invalid-feedback">
                                <?= $validation->getError('password') ?>
                            </div>
                        </div>
                        <small class="form-text text-muted">Minimum 6 characters</small>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="password_confirm" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control <?= ($validation->hasError('password_confirm')) ? 'is-invalid' : '' ?>" 
                                   id="password_confirm" name="password_confirm" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                <i class="fas fa-eye"></i>
                            </button>
                            <div class="invalid-feedback">
                                <?= $validation->getError('password_confirm') ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="whatsapp_number" class="form-label">WhatsApp Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fab fa-whatsapp"></i></span>
                            <input type="tel" class="form-control <?= ($validation->hasError('whatsapp_number')) ? 'is-invalid' : '' ?>" 
                                   id="whatsapp_number" name="whatsapp_number" value="<?= old('whatsapp_number') ?>" required>
                            <div class="invalid-feedback">
                                <?= $validation->getError('whatsapp_number') ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="contact_number" class="form-label">Contact Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            <input type="tel" class="form-control <?= ($validation->hasError('contact_number')) ? 'is-invalid' : '' ?>" 
                                   id="contact_number" name="contact_number" value="<?= old('contact_number') ?>" required>
                            <div class="invalid-feedback">
                                <?= $validation->getError('contact_number') ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                    <textarea class="form-control <?= ($validation->hasError('address')) ? 'is-invalid' : '' ?>" 
                              id="address" name="address" rows="2" required><?= old('address') ?></textarea>
                    <div class="invalid-feedback">
                        <?= $validation->getError('address') ?>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="branch" class="form-label">Branch <span class="text-danger">*</span></label>
                        <select class="form-select <?= ($validation->hasError('branch')) ? 'is-invalid' : '' ?>" 
                                id="branch" name="branch" required>
                            <option value="" disabled selected>Select Branch</option>
                            <option value="Branch 1" <?= (old('branch') == 'Branch 1') ? 'selected' : '' ?>>Branch 1</option>
                            <option value="Branch 2" <?= (old('branch') == 'Branch 2') ? 'selected' : '' ?>>Branch 2</option>
                            <option value="Branch 3" <?= (old('branch') == 'Branch 3') ? 'selected' : '' ?>>Branch 3</option>
                        </select>
                        <div class="invalid-feedback">
                            <?= $validation->getError('branch') ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="sub_branch" class="form-label">Sub Branch <span class="text-danger">*</span></label>
                        <select class="form-select <?= ($validation->hasError('sub_branch')) ? 'is-invalid' : '' ?>" 
                                id="sub_branch" name="sub_branch" required>
                            <option value="" disabled selected>Select Sub Branch</option>
                            <option value="Sub Branch A" <?= (old('sub_branch') == 'Sub Branch A') ? 'selected' : '' ?>>Sub Branch A</option>
                            <option value="Sub Branch B" <?= (old('sub_branch') == 'Sub Branch B') ? 'selected' : '' ?>>Sub Branch B</option>
                            <option value="Sub Branch C" <?= (old('sub_branch') == 'Sub Branch C') ? 'selected' : '' ?>>Sub Branch C</option>
                        </select>
                        <div class="invalid-feedback">
                            <?= $validation->getError('sub_branch') ?>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input <?= ($validation->hasError('terms')) ? 'is-invalid' : '' ?>" 
                           id="terms" name="terms" required>
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="#">Terms and Conditions</a> <span class="text-danger">*</span>
                    </label>
                    <div class="invalid-feedback">
                        <?= $validation->getError('terms') ? 'You must agree to the terms and conditions' : '' ?>
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-user-plus me-2"></i> Create Account
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="auth-footer">
        <p>Already have an account? <a href="<?= site_url('login') ?>">Sign In</a></p>
        <p class="mb-0">&copy; <?= date('Y') ?> Family Directory. All rights reserved.</p>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const passwordInput = this.previousElementSibling;
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
    
    // Dynamic sub-branches based on branch selection
    document.getElementById('branch').addEventListener('change', function() {
        const branch = this.value;
        const subBranchSelect = document.getElementById('sub_branch');
        
        // Clear existing options
        subBranchSelect.innerHTML = '<option value="" disabled selected>Select Sub Branch</option>';
        
        // Add options based on selected branch
        if (branch === 'Branch 1') {
            addSubBranchOption('Sub Branch A1');
            addSubBranchOption('Sub Branch A2');
            addSubBranchOption('Sub Branch A3');
        } else if (branch === 'Branch 2') {
            addSubBranchOption('Sub Branch B1');
            addSubBranchOption('Sub Branch B2');
        } else if (branch === 'Branch 3') {
            addSubBranchOption('Sub Branch C1');
            addSubBranchOption('Sub Branch C2');
            addSubBranchOption('Sub Branch C3');
            addSubBranchOption('Sub Branch C4');
        }
        
        function addSubBranchOption(value) {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = value;
            subBranchSelect.appendChild(option);
        }
    });
</script>
<?= $this->endSection() ?>
