<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- About Hero Section -->
<section class="py-5" style="background: linear-gradient(135deg, #fff8dc 0%, #ffd700 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center animate-fade-in">
                <h1 class="display-4 fw-bold text-maroon mb-4">
                    <?= lang('Public/About.heading') ?>
                </h1>
                <p class="lead text-muted">
                    <?= lang('Public/About.content') ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="animate-fade-in">
                    <img src="https://via.placeholder.com/500x300/ffd700/800000?text=Our+Mission"
                         alt="Our Mission" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="animate-fade-in">
                    <h2 class="h1 text-maroon mb-4">
                        <i class="fas fa-bullseye text-golden me-3"></i>
                        <?= lang('Public/About.mission_title') ?>
                    </h2>
                    <p class="lead text-muted">
                        <?= lang('Public/About.mission_content') ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision Section -->
<section class="py-5" style="background: var(--light-golden);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-2">
                <div class="animate-fade-in">
                    <img src="https://via.placeholder.com/500x300/800000/ffd700?text=Our+Vision"
                         alt="Our Vision" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="animate-fade-in">
                    <h2 class="h1 text-maroon mb-4">
                        <i class="fas fa-eye text-golden me-3"></i>
                        <?= lang('Public/About.vision_title') ?>
                    </h2>
                    <p class="lead text-muted">
                        <?= lang('Public/About.vision_content') ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-5">
    <div class="container">
        <div class="animate-fade-in">
            <h2 class="section-title">
                <?= lang('Public/About.values_title') ?>
            </h2>

            <div class="row g-4">
                <?php $values = lang('Public/About.values'); ?>
                <?php if ($values): ?>
                    <?php foreach ($values as $title => $description): ?>
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center p-4">
                                    <div class="feature-icon mx-auto mb-3">
                                        <i class="fas fa-heart"></i>
                                    </div>
                                    <h5 class="card-title text-maroon mb-3">
                                        <?php
                                        // Translate value titles if they exist in Malayalam
                                        $translatedTitle = $title;
                                        if (session('lang') === 'ml') {
                                            $malayalamValues = [
                                                'Family First' => 'കുടുംബം ആദ്യം',
                                                'Cultural Preservation' => 'സാംസ്കാരിക സംരക്ഷണം',
                                                'Security' => 'സുരക്ഷ',
                                                'Innovation' => 'നവീകരണം',
                                                'Community' => 'സമൂഹം'
                                            ];
                                            $translatedTitle = $malayalamValues[$title] ?? $title;
                                        }
                                        echo $translatedTitle;
                                        ?>
                                    </h5>
                                    <p class="card-text text-muted">
                                        <?php
                                        // Translate value descriptions if they exist in Malayalam
                                        $translatedDesc = $description;
                                        if (session('lang') === 'ml') {
                                            $malayalamDescriptions = [
                                                'We prioritize family connections and relationships above all else.' => 'എല്ലാത്തിനുമുപരിയായി കുടുംബ ബന്ധങ്ങളും ബന്ധങ്ങളും ഞങ്ങൾ മുൻഗണന നൽകുന്നു.',
                                                'We respect and help preserve cultural traditions and values.' => 'സാംസ്കാരിക പാരമ്പര്യങ്ങളും മൂല്യങ്ങളും ഞങ്ങൾ ബഹുമാനിക്കുകയും സംരക്ഷിക്കാൻ സഹായിക്കുകയും ചെയ്യുന്നു.',
                                                'We ensure the privacy and security of all family information.' => 'എല്ലാ കുടുംബ വിവരങ്ങളുടെയും സ്വകാര്യതയും സുരക്ഷയും ഞങ്ങൾ ഉറപ്പാക്കുന്നു.',
                                                'We continuously improve our platform with modern technology.' => 'ആധുനിക സാങ്കേതികവിദ്യയോടെ ഞങ്ങളുടെ പ്ലാറ്റ്ഫോം തുടർച്ചയായി മെച്ചപ്പെടുത്തുന്നു.',
                                                'We foster a sense of community and belonging among all users.' => 'എല്ലാ ഉപയോക്താക്കൾക്കിടയിലും സമൂഹബോധവും അവകാശബോധവും വളർത്തുന്നു.'
                                            ];
                                            $translatedDesc = $malayalamDescriptions[$description] ?? $description;
                                        }
                                        echo $translatedDesc;
                                        ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5" style="background: linear-gradient(135deg, #800000 0%, #660000 100%); color: white;">
    <div class="container">
        <div class="animate-fade-in">
            <h2 class="section-title" style="color: var(--golden-yellow);">
                <?= lang('Public/About.features_title') ?>
            </h2>

            <div class="row g-4">
                <?php $features = lang('Public/About.features'); ?>
                <?php if ($features): ?>
                    <?php foreach ($features as $feature): ?>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-start">
                                <div class="feature-icon me-3" style="background: rgba(255, 215, 0, 0.2); border: 2px solid var(--golden-yellow);">
                                    <i class="fas fa-check text-golden"></i>
                                </div>
                                <div>
                                    <p class="mb-0">
                                        <?php
                                        // Translate features if they exist in Malayalam
                                        $translatedFeature = $feature;
                                        if (session('lang') === 'ml') {
                                            $malayalamFeatures = [
                                                'Secure family member registration and management' => 'കുടുംബാംഗങ്ങളുടെ സുരക്ഷിത രജിസ്ട്രേഷനും നിർവ്വഹണവും',
                                                'Comprehensive contact directory with search functionality' => 'തിരയൽ സൗകര്യമുള്ള സമഗ്ര കോൺടാക്റ്റ് ഡയറക്ടറി',
                                                'Notice board for important announcements' => 'പ്രധാന പ്രഖ്യാപനങ്ങൾക്കുള്ള നോട്ടീസ് ബോർഡ്',
                                                'Bulk email system for family communications' => 'കുടുംബ ആശയവിനിമയത്തിനുള്ള ബൾക്ക് ഇമെയിൽ സിസ്റ്റം',
                                                'Multi-language support for diverse communities' => 'വൈവിധ്യമാർന്ന സമൂഹങ്ങൾക്കുള്ള ബഹുഭാഷാ പിന്തുണ',
                                                'Mobile-responsive design for access anywhere' => 'എവിടെ നിന്നും ആക്സസ് ചെയ്യാനുള്ള മൊബൈൽ-റെസ്പോൺസീവ് ഡിസൈൻ'
                                            ];
                                            $translatedFeature = $malayalamFeatures[$feature] ?? $feature;
                                        }
                                        echo $translatedFeature;
                                        ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>