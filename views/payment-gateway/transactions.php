<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Payment Transactions</h4>
            <a href="<?= APP_URL ?>/payment-gateway/settings" class="btn btn-secondary">
                <i class="fas fa-cog"></i> Gateway Settings
            </a>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Paid At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $txn): ?>
                        <tr>
                            <td><?= htmlspecialchars($txn['transaction_reference']) ?></td>
                            <td><?= number_format($txn['amount'], 2) ?></td>
                            <td><?= ucfirst($txn['payment_method']) ?></td>
                            <td>
                                <span class="badge bg-<?= $txn['status'] === 'success' ? 'success' : ($txn['status'] === 'failed' ? 'danger' : 'warning') ?>">
                                    <?= ucfirst($txn['status']) ?>
                                </span>
                            </td>
                            <td><?= $txn['paid_at'] ?? '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="5" class="text-center">No transactions found</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
