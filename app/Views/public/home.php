<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="py-5" style="background: linear-gradient(135deg, #fff8dc 0%, #ffd700 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="animate-fade-in">
                    <h2 class="display-4 fw-bold text-maroon mb-4">
                        <?= lang('Public/Home.welcome_message') ?>
                    </h2>
                    <p class="lead mb-4 text-muted">
                        <?= lang('Public/Home.description') ?>
                    </p>
                    <div class="d-flex gap-3">
                        <a href="/directory" class="btn btn-primary btn-lg">
                            <i class="fas fa-address-book me-2"></i><?= lang('Public/Home.directory') ?>
                        </a>
                        <a href="/register" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-user-plus me-2"></i><?= lang('Public/Home.get_started') ?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="animate-fade-in">
                    <img src="https://via.placeholder.com/600x400/ffd700/800000?text=Family+Directory"
                         alt="Family Directory" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title">
            <?= lang('Public/Home.features_title') ?? 'Our Features' ?>
        </h2>

        <div class="row g-4">
            <?php $features = lang('Public/Home.features'); ?>
            <?php if ($features): ?>
                <?php foreach ($features as $title => $description): ?>
                    <div class="col-lg-6">
                        <div class="feature-card animate-fade-in">
                            <div class="feature-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h4 class="feature-title"><?= $title ?></h4>
                            <p class="text-muted mb-0">
                                <?php
                                // Translate feature descriptions if they exist in Malayalam
                                $translatedDesc = $description;
                                if (session('lang') === 'ml') {
                                    $malayalamFeatures = [
                                        'Complete user registration and management system' => 'സമ്പൂർണ ഉപയോക്തൃ രജിസ്ട്രേഷനും നിർവ്വഹണ സിസ്റ്റവും',
                                        'Searchable directory of all family members' => 'എല്ലാ കുടുംബാംഗങ്ങളുടെയും തിരയാവുന്ന ഡയറക്ടറി',
                                        'Notice board for important announcements' => 'പ്രധാന പ്രഖ്യാപനങ്ങൾക്കുള്ള നോട്ടീസ് ബോർഡ്',
                                        'Bulk email communication system' => 'ബൾക്ക് ഇമെയിൽ ആശയവിനിമയ സിസ്റ്റം',
                                        'Comprehensive admin dashboard for management' => 'നിർവ്വഹണത്തിനുള്ള സമഗ്ര അഡ്മിൻ ഡാഷ്ബോർഡ്'
                                    ];
                                    $translatedDesc = $malayalamFeatures[$description] ?? $description;
                                }
                                echo $translatedDesc;
                                ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5" style="background: linear-gradient(135deg, #800000 0%, #660000 100%); color: white;">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3">
                <div class="animate-fade-in">
                    <h3 class="display-6 fw-bold text-golden">
                        <?php
                        $totalUsers = (new \App\Models\UserModel())->where('role', 'normal')->countAllResults();
                        echo $totalUsers;
                        ?>
                    </h3>
                    <p><?= lang('Public/Directory.total_members') ?? 'Total Members' ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="animate-fade-in">
                    <h3 class="display-6 fw-bold text-golden">
                        <?php
                        $branches = (new \App\Models\UserModel())->getBranches();
                        echo count($branches);
                        ?>
                    </h3>
                    <p>Branches</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="animate-fade-in">
                    <h3 class="display-6 fw-bold text-golden">
                        <?php
                        $notices = (new \App\Models\NoticeModel())->countAllResults();
                        echo $notices;
                        ?>
                    </h3>
                    <p>Notices</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="animate-fade-in">
                    <h3 class="display-6 fw-bold text-golden">24/7</h3>
                    <p>Support</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5" style="background: var(--light-golden);">
    <div class="container text-center">
        <div class="animate-fade-in">
            <h2 class="mb-4" style="color: var(--maroon);">
                <?= lang('Public/Home.join_title') ?? 'Join Our Family Directory' ?>
            </h2>
            <p class="lead mb-4 text-muted">
                <?= lang('Public/Home.join_description') ?? 'Become part of our growing family community and stay connected with your loved ones.' ?>
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="/register" class="btn btn-primary btn-lg">
                    <i class="fas fa-user-plus me-2"></i><?= lang('Public/Home.register') ?>
                </a>
                <a href="/directory" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-address-book me-2"></i><?= lang('Public/Home.browse_directory') ?? 'Browse Directory' ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>