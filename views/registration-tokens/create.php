<?php ob_start(); ?>
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Generate Registration Tokens</h4>
            <a href="<?= APP_URL ?>/registration-tokens" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        
        <?php if (Session::hasFlash('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= Session::getFlash('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="stat-card">
            <form method="POST" action="<?= APP_URL ?>/registration-tokens">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="mb-3">
                    <label class="form-label">Number of Tokens *</label>
                    <input type="number" name="count" class="form-control" required min="1" max="100" value="10">
                    <small class="text-muted">Maximum 100 tokens at a time</small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Price per Token *</label>
                    <input type="number" name="price" class="form-control" required min="0" step="0.01" value="0.00">
                    <small class="text-muted">Set to 0 for free registration</small>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-ticket-alt"></i> Generate Tokens
                </button>
                <a href="<?= APP_URL ?>/registration-tokens" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
        
        <div class="stat-card mt-4">
            <h5 class="mb-3">Token Information</h5>
            <ul>
                <li>Token format: 7 numbers followed by 3 letters (e.g., 1234567ABC)</li>
                <li>Tokens are valid for 30 days after generation</li>
                <li>Parents can purchase tokens to apply for admission</li>
                <li>Each token can be used only once</li>
                <li>Token status: Available → Purchased → Used</li>
            </ul>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
