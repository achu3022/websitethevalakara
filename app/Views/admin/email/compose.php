<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Compose Email</h1>
                <a href="/admin/email/logs" class="btn btn-outline-secondary">View Email Logs</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Email Composition</h5>
                </div>
                <div class="card-body">
                    <form id="emailForm">
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject *</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control" id="message" name="message" rows="10" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Target Recipients</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="target_role" class="form-label">Role</label>
                                    <select class="form-select" id="target_role" name="target_role" required>
                                        <option value="all">All Users</option>
                                        <option value="normal">Approved Users</option>
                                        <option value="pending">Pending Users</option>
                                        <option value="admin">Administrators</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="target_branch" class="form-label">Branch (Optional)</label>
                                    <select class="form-select" id="target_branch" name="target_branch">
                                        <option value="">All Branches</option>
                                        <?php foreach ($branches as $branch): ?>
                                            <option value="<?= $branch['branch'] ?>"><?= $branch['branch'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="target_sub_branch" class="form-label">Sub-Branch (Optional)</label>
                            <select class="form-select" id="target_sub_branch" name="target_sub_branch">
                                <option value="">All Sub-Branches</option>
                                <?php foreach ($subBranches as $subBranch): ?>
                                    <option value="<?= $subBranch['sub_branch'] ?>"><?= $subBranch['sub_branch'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="button" class="btn btn-secondary me-md-2" onclick="previewRecipients()">
                                Preview Recipients
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>
                                Send Email
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Recipients Preview -->
            <div class="card" id="recipientsPreview" style="display: none;">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recipients Preview</h5>
                </div>
                <div class="card-body">
                    <div id="recipientsCount">Loading...</div>
                    <div id="recipientsSample" class="mt-2"></div>
                </div>
            </div>

            <!-- Sending Progress -->
            <div class="card" id="sendingProgress" style="display: none;">
                <div class="card-header">
                    <h5 class="card-title mb-0">Sending Progress</h5>
                </div>
                <div class="card-body">
                    <div class="progress mb-3">
                        <div class="progress-bar" role="progressbar" style="width: 0%" id="progressBar"></div>
                    </div>
                    <div id="sendingStatus">Preparing to send...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let emailForm = document.getElementById('emailForm');

emailForm.addEventListener('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(emailForm);
    let progressCard = document.getElementById('sendingProgress');
    let progressBar = document.getElementById('progressBar');
    let sendingStatus = document.getElementById('sendingStatus');

    // Show progress
    progressCard.style.display = 'block';
    progressBar.style.width = '0%';
    sendingStatus.textContent = 'Sending email...';

    fetch('/admin/email/send', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            progressBar.style.width = '100%';
            sendingStatus.textContent = 'Email sent successfully!';
            setTimeout(() => {
                window.location.href = '/admin/email/logs';
            }, 2000);
        } else {
            sendingStatus.textContent = 'Error: ' + data.error;
            progressBar.classList.add('bg-danger');
        }
    })
    .catch(error => {
        sendingStatus.textContent = 'Error sending email: ' + error.message;
        progressBar.classList.add('bg-danger');
    });
});

function previewRecipients() {
    let formData = new FormData(emailForm);
    let previewCard = document.getElementById('recipientsPreview');
    let recipientsCount = document.getElementById('recipientsCount');
    let recipientsSample = document.getElementById('recipientsSample');

    // Show preview card
    previewCard.style.display = 'block';
    recipientsCount.textContent = 'Loading...';

    fetch('/admin/email/preview-recipients?' + new URLSearchParams(formData), {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        recipientsCount.textContent = `${data.count} recipients will receive this email`;

        if (data.sample && data.sample.length > 0) {
            let sampleHtml = '<small class="text-muted">Sample recipients:</small><br>';
            data.sample.forEach(recipient => {
                sampleHtml += `<small>• ${recipient.firstname} ${recipient.lastname} (${recipient.email})</small><br>`;
            });
            recipientsSample.innerHTML = sampleHtml;
        }
    })
    .catch(error => {
        recipientsCount.textContent = 'Error loading preview';
    });
}

// Preview recipients when form changes
document.getElementById('target_role').addEventListener('change', previewRecipients);
document.getElementById('target_branch').addEventListener('change', previewRecipients);
document.getElementById('target_sub_branch').addEventListener('change', previewRecipients);
</script>

<?= $this->endSection() ?>