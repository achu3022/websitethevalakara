<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Directory Hero Section -->
<section class="py-5" style="background: linear-gradient(135deg, #fff8dc 0%, #ffd700 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center animate-fade-in">
                <h1 class="display-4 fw-bold text-maroon mb-4">
                    <?= lang('Public/Directory.heading') ?>
                </h1>
                <p class="lead text-muted">
                    <?= lang('Public/Directory.description') ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Search and Filter Section -->
<section class="py-4">
    <div class="container">
        <div class="card border-0 shadow-sm animate-fade-in">
            <div class="card-body p-4">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label fw-bold">
                            <i class="fas fa-search me-2 text-golden"></i>
                            <?= lang('Public/Directory.search') ?>
                        </label>
                        <input type="text" class="form-control" id="search" name="search"
                               value="<?= $search ?>" placeholder="<?= lang('Public/Directory.search') ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="branch" class="form-label fw-bold">
                            <i class="fas fa-map-marker-alt me-2 text-golden"></i>
                            <?= lang('Public/Directory.filter_by_branch') ?>
                        </label>
                        <select class="form-select" id="branch" name="branch">
                            <option value=""><?= lang('Public/Directory.all_branches') ?></option>
                            <?php foreach ($branches as $branch): ?>
                                <option value="<?= $branch['branch'] ?>"
                                        <?= $selectedBranch === $branch['branch'] ? 'selected' : '' ?>>
                                    <?= $branch['branch'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="sub_branch" class="form-label fw-bold">
                            <i class="fas fa-map-marker-alt me-2 text-golden"></i>
                            <?= lang('Public/Directory.filter_by_sub_branch') ?>
                        </label>
                        <select class="form-select" id="sub_branch" name="sub_branch">
                            <option value=""><?= lang('Public/Directory.all_sub_branches') ?></option>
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
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-2"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Results Info -->
<?php if (!empty($users) || $search || $selectedBranch || $selectedSubBranch): ?>
<section class="py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <p class="mb-0 text-muted">
                        <?php if (empty($users)): ?>
                            <?= lang('Public/Directory.no_members_found') ?>
                        <?php else: ?>
                            Showing <?= count($users) ?> members
                            <?php if ($search || $selectedBranch || $selectedSubBranch): ?>
                                (filtered)
                            <?php endif; ?>
                        <?php endif; ?>
                    </p>
                    <div class="d-flex align-items-center">
                        <label for="per_page" class="form-label me-2 mb-0">Show:</label>
                        <select class="form-select form-select-sm" id="per_page" name="per_page"
                                style="width: auto;" onchange="updatePerPage(this.value)">
                            <option value="12" <?= $perPage == 12 ? 'selected' : '' ?>>12</option>
                            <option value="24" <?= $perPage == 24 ? 'selected' : '' ?>>24</option>
                            <option value="48" <?= $perPage == 48 ? 'selected' : '' ?>>48</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Directory Members -->
<section class="py-4">
    <div class="container">
        <?php if (empty($users)): ?>
            <div class="text-center py-5 animate-fade-in">
                <i class="fas fa-address-book fa-4x text-muted mb-4"></i>
                <h3 class="text-maroon mb-3">
                    <?php if ($search || $selectedBranch || $selectedSubBranch): ?>
                        <?= lang('Public/Directory.no_members_found') ?>
                    <?php else: ?>
                        Welcome to Family Directory
                    <?php endif; ?>
                </h3>
                <p class="text-muted lead">
                    <?php if ($search || $selectedBranch || $selectedSubBranch): ?>
                        Try adjusting your search or filter criteria.
                    <?php else: ?>
                        Our family members will be listed here once they register and get approved.
                    <?php endif; ?>
                </p>
                <?php if ($search || $selectedBranch || $selectedSubBranch): ?>
                    <a href="/directory" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i><?= lang('Public/Directory.back_to_directory') ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($users as $user): ?>
                    <div class="col-lg-6 col-xl-4">
                        <div class="directory-card animate-fade-in">
                            <div class="d-flex align-items-start">
                                <div class="member-avatar me-3">
                                    <?= strtoupper(substr($user['firstname'], 0, 1)) ?>
                                </div>
                                <div class="flex-grow-1">
                                    <h4 class="mb-2">
                                        <?= $user['firstname'] ?> <?= $user['middlename'] ?> <?= $user['lastname'] ?>
                                    </h4>

                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="fas fa-map-marker-alt me-2 text-golden"></i>
                                            <small class="text-muted">
                                                <strong><?= lang('Public/Directory.branch') ?>:</strong> <?= $user['branch'] ?>
                                            </small>
                                        </div>
                                        <?php if (!empty($user['sub_branch'])): ?>
                                            <div class="d-flex align-items-center mb-1">
                                                <i class="fas fa-map-marker-alt me-2 text-golden"></i>
                                                <small class="text-muted">
                                                    <strong><?= lang('Public/Directory.sub_branch') ?>:</strong> <?= $user['sub_branch'] ?>
                                                </small>
                                            </div>
                                        <?php endif; ?>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar me-2 text-golden"></i>
                                            <small class="text-muted">
                                                <strong><?= lang('Public/Directory.member_since') ?>:</strong>
                                                <?= date('M Y', strtotime($user['created_at'])) ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="member-contact">
                                        <?php if (!empty($user['whatsapp_number'])): ?>
                                            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $user['whatsapp_number']) ?>"
                                               class="contact-btn whatsapp-btn" target="_blank"
                                               title="WhatsApp">
                                                <i class="fab fa-whatsapp"></i>
                                            </a>
                                        <?php endif; ?>

                                        <?php if (!empty($user['contact_number'])): ?>
                                            <a href="tel:<?= $user['contact_number'] ?>"
                                               class="contact-btn call-btn"
                                               title="Call">
                                                <i class="fas fa-phone"></i>
                                            </a>
                                        <?php endif; ?>

                                        <?php if (!empty($user['email'])): ?>
                                            <a href="mailto:<?= $user['email'] ?>"
                                               class="contact-btn email-btn"
                                               title="Email">
                                                <i class="fas fa-envelope"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($pager->getPageCount() > 1): ?>
                <div class="d-flex justify-content-center mt-5">
                    <?= $pager->links() ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<script>
function updatePerPage(perPage) {
    const url = new URL(window.location);
    url.searchParams.set('per_page', perPage);
    window.location = url.toString();
}
</script>

<?= $this->endSection() ?>