<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Payment Types</h4>
            <a href="<?= APP_URL ?>/payment-types/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Payment Type
            </a>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Description</th>
                            <th>Recurring</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payment_types as $type): ?>
                        <tr>
                            <td><?= htmlspecialchars($type['name']) ?></td>
                            <td><?= htmlspecialchars($type['code']) ?></td>
                            <td><?= htmlspecialchars(substr($type['description'] ?? '', 0, 50)) ?>...</td>
                            <td>
                                <?php if ($type['is_recurring']): ?>
                                    <span class="badge bg-info"><?= ucfirst($type['recurring_interval']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">No</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= $type['status'] === 'active' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($type['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= APP_URL ?>/payment-types/edit/<?= $type['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="<?= APP_URL ?>/payment-types/delete/<?= $type['id'] ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($payment_types)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No payment types found</td>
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
