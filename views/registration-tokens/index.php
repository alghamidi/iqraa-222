<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Registration Tokens</h4>
            <a href="<?= APP_URL ?>/registration-tokens/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Generate Tokens
            </a>
        </div>
        
        <?php if (Session::hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= Session::getFlash('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (Session::hasFlash('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= Session::getFlash('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Token</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Purchased By</th>
                            <th>Purchased At</th>
                            <th>Expires At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tokens as $token): ?>
                        <tr>
                            <td><code><?= htmlspecialchars($token['token']) ?></code></td>
                            <td><?= number_format($token['price'], 2) ?></td>
                            <td>
                                <span class="badge bg-<?= $token['status'] === 'available' ? 'success' : ($token['status'] === 'purchased' ? 'warning' : ($token['status'] === 'used' ? 'info' : 'danger')) ?>">
                                    <?= ucfirst($token['status']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($token['parent_name'] ?? '-') ?></td>
                            <td><?= $token['purchased_at'] ? date('M d, Y H:i', strtotime($token['purchased_at'])) : '-' ?></td>
                            <td><?= $token['expires_at'] ? date('M d, Y', strtotime($token['expires_at'])) : '-' ?></td>
                            <td>
                                <?php if ($token['status'] === 'available'): ?>
                                    <button onclick="copyToken('<?= $token['token'] ?>')" class="btn btn-sm btn-info">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($tokens)): ?>
                        <tr>
                            <td colspan="7" class="text-center">No tokens found</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function copyToken(token) {
    navigator.clipboard.writeText(token);
    alert('Token copied: ' + token);
}
</script>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
