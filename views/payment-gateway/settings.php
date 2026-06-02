<?php ob_start(); ?>
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Payment Gateway Settings</h4>
            <a href="<?= APP_URL ?>/payment-gateway/transactions" class="btn btn-info">
                <i class="fas fa-list"></i> View Transactions
            </a>
        </div>
        
        <div class="stat-card">
            <h5 class="mb-4">Paystack Configuration</h5>
            <form method="POST" action="<?= APP_URL ?>/payment-gateway/settings">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="mb-3">
                    <label class="form-label">Public Key *</label>
                    <input type="text" name="public_key" class="form-control" required value="<?= htmlspecialchars($gateway_config['public_key'] ?? '') ?>" placeholder="pk_test_xxxxxxxxxxxx">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Secret Key *</label>
                    <input type="password" name="secret_key" class="form-control" required value="<?= htmlspecialchars($gateway_config['secret_key'] ?? '') ?>" placeholder="sk_test_xxxxxxxxxxxx">
                </div>
                
                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="is_active" <?= $gateway_config['is_active'] ?? false ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_active">Enable Paystack Payment</label>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="test_mode" class="form-check-input" id="test_mode" <?= $gateway_config['test_mode'] ?? true ? 'checked' : '' ?>>
                        <label class="form-check-label" for="test_mode">Test Mode</label>
                    </div>
                    <small class="text-muted">Uncheck to use live mode for actual payments</small>
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Get your Paystack API keys from <a href="https://paystack.co" target="_blank">paystack.co</a>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Settings
                </button>
            </form>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
