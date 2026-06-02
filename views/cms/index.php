<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <h4 class="mb-4">Content Management System</h4>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-primary text-white">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h5>Settings</h5>
                    <p class="text-muted mb-3">Configure school information and homepage</p>
                    <a href="<?= APP_URL ?>/cms/settings" class="btn btn-primary">
                        <i class="fas fa-cog"></i> Manage Settings
                    </a>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-success text-white">
                        <i class="fas fa-images"></i>
                    </div>
                    <h5>Sliders</h5>
                    <p class="text-muted mb-3">Manage homepage slider images</p>
                    <a href="<?= APP_URL ?>/cms/sliders" class="btn btn-success">
                        <i class="fas fa-images"></i> Manage Sliders
                    </a>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-info text-white">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <h5>Testimonials</h5>
                    <p class="text-muted mb-3">Manage parent testimonials</p>
                    <a href="<?= APP_URL ?>/cms/testimonials" class="btn btn-info">
                        <i class="fas fa-quote-left"></i> Manage Testimonials
                    </a>
                </div>
            </div>
        </div>
        
        <div class="stat-card">
            <h5 class="mb-4">Quick Stats</h5>
            <div class="row">
                <div class="col-md-3">
                    <div class="text-center">
                        <h3><?= count($sliders) ?></h3>
                        <p class="text-muted">Active Sliders</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h3><?= count($testimonials) ?></h3>
                        <p class="text-muted">Testimonials</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h3><?= count($pages) ?></h3>
                        <p class="text-muted">CMS Pages</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h3><?= $settings ? 'Configured' : 'Not Set' ?></h3>
                        <p class="text-muted">Homepage Settings</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
