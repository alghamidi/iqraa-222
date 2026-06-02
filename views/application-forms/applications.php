<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Applications</h4>
            <div>
                <a href="<?= APP_URL ?>/application-forms/fields" class="btn btn-info">
                    <i class="fas fa-cog"></i> Manage Form Fields
                </a>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Application No</th>
                            <th>Student Name</th>
                            <th>Program</th>
                            <th>Class</th>
                            <th>Academic Year</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                        <tr>
                            <td><?= htmlspecialchars($app['application_number']) ?></td>
                            <td><?= htmlspecialchars($app['first_name'] . ' ' . $app['last_name']) ?></td>
                            <td><?= htmlspecialchars($app['program_name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($app['class_name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($app['academic_year']) ?></td>
                            <td>
                                <span class="badge bg-<?= $app['status'] === 'approved' || $app['status'] === 'admitted' ? 'success' : ($app['status'] === 'rejected' ? 'danger' : 'warning') ?>">
                                    <?= ucfirst(str_replace('_', ' ', $app['status'])) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?= $app['payment_status'] === 'paid' ? 'success' : ($app['payment_status'] === 'failed' ? 'danger' : 'warning') ?>">
                                    <?= ucfirst($app['payment_status']) ?>
                                </span>
                            </td>
                            <td><?= $app['submitted_at'] ?></td>
                            <td>
                                <a href="<?= APP_URL ?>/application-forms/review/<?= $app['id'] ?>" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Review
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($applications)): ?>
                        <tr>
                            <td colspan="9" class="text-center">No applications found</td>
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
