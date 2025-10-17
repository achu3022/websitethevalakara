<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Family Directory</h1>
                <a href="/dashboard" class="btn btn-outline-primary">Back to Dashboard</a>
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
                                   value="<?= $search ?>" placeholder="Search by name, email, phone...">
                        </div>
                        <div class="col-md-3">
                            <label for="branch" class="form-label">Branch</label>
                            <select class="form-select" id="branch" name="branch">
                                <option value="">All Branches</option>
                                <?php foreach ($branches as $branch): ?>
                                    <option value="<?= $branch['branch'] ?>"
                                            <?= $selectedBranch === $branch['branch'] ? 'selected' : '' ?>>
                                        <?= $branch['branch'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="sub_branch" class="form-label">Sub-Branch</label>
                            <select class="form-select" id="sub_branch" name="sub_branch">
                                <option value="">All Sub-Branches</option>
                                <?php foreach ($subBranches as $subBranch): ?>
                                    <option value="<?= $subBranch['sub_branch'] ?>"
                                            <?= $selectedSubBranch === $subBranch['sub_branch'] ? 'selected' : '' ?>>
                                        <?= $subBranch['sub_branch'] ?>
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

    <!-- Results Info -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <p class="mb-0 text-muted">
                    Showing <?= count($users) ?> contacts
                    <?php if ($search || $selectedBranch || $selectedSubBranch): ?>
                        (filtered)
                    <?php endif; ?>
                </p>
                <div class="d-flex align-items-center">
                    <label for="per_page" class="form-label me-2 mb-0">Show:</label>
                    <select class="form-select form-select-sm" id="per_page" name="per_page"
                            style="width: auto;" onchange="updatePerPage(this.value)">
                        <option value="10" <?= $perPage == 10 ? 'selected' : '' ?>>10</option>
                        <option value="25" <?= $perPage == 25 ? 'selected' : '' ?>>25</option>
                        <option value="50" <?= $perPage == 50 ? 'selected' : '' ?>>50</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Contacts Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <?php if (empty($users)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-address-book fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No contacts found</h5>
                            <p class="text-muted">Try adjusting your search or filter criteria.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Branch</th>
                                        <th>Sub-Branch</th>
                                        <th>WhatsApp</th>
                                        <th>Contact</th>
                                        <th>Email</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td>
                                                <strong><?= $user['firstname'] ?> <?= $user['middlename'] ?> <?= $user['lastname'] ?></strong>
                                            </td>
                                            <td><?= $user['branch'] ?></td>
                                            <td><?= $user['sub_branch'] ?></td>
                                            <td>
                                                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $user['whatsapp_number']) ?>"
                                                   target="_blank" class="btn btn-sm btn-success">
                                                    <i class="fab fa-whatsapp"></i>
                                                </a>
                                            </td>
                                            <td>
                                                <a href="tel:<?= $user['contact_number'] ?>" class="btn btn-sm btn-info">
                                                    <i class="fas fa-phone"></i>
                                                </a>
                                            </td>
                                            <td>
                                                <a href="mailto:<?= $user['email'] ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-envelope"></i>
                                                </a>
                                            </td>
                                            <td>
                                                <a href="/contacts/view/<?= $user['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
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
function updatePerPage(perPage) {
    const url = new URL(window.location);
    url.searchParams.set('per_page', perPage);
    window.location = url.toString();
}
</script>

<?= $this->endSection() ?>