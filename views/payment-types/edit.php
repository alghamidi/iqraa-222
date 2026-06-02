<?php ob_start(); ?>
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Edit Payment Type</h4>
            <a href="<?= APP_URL ?>/payment-types" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        
        <div class="stat-card">
            <form method="POST" action="<?= APP_URL ?>/payment-types/update/<?= $payment_type['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($payment_type['name']) ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Code *</label>
                        <input type="text" name="code" class="form-control" required value="<?= htmlspecialchars($payment_type['code']) ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($payment_type['description']) ?></textarea>
                </div>
                
                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_recurring" class="form-check-input" id="is_recurring" <?= $payment_type['is_recurring'] ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_recurring">Is Recurring Payment</label>
                    </div>
                </div>
                
                <div class="mb-3" id="recurring_interval_div" style="display: <?= $payment_type['is_recurring'] ? 'block' : 'none' ?>;">
                    <label class="form-label">Recurring Interval</label>
                    <select name="recurring_interval" class="form-select">
                        <option value="daily" <?= $payment_type['recurring_interval'] === 'daily' ? 'selected' : '' ?>>Daily</option>
                        <option value="weekly" <?= $payment_type['recurring_interval'] === 'weekly' ? 'selected' : '' ?>>Weekly</option>
                        <option value="monthly" <?= $payment_type['recurring_interval'] === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                        <option value="yearly" <?= $payment_type['recurring_interval'] === 'yearly' ? 'selected' : '' ?>>Yearly</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" <?= $payment_type['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $payment_type['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Payment Type
                    </button>
                    <a href="<?= APP_URL ?>/payment-types" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('is_recurring').addEventListener('change', function() {
    document.getElementById('recurring_interval_div').style.display = this.checked ? 'block' : 'none';
});
</script>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
