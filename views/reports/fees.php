<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Fee Report</h4>
            <a href="<?= APP_URL ?>/reports" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Reports
            </a>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Fee Name</th>
                            <th>Academic Year</th>
                            <th>Students</th>
                            <th>Total Due</th>
                            <th>Total Paid</th>
                            <th>Total Pending</th>
                            <th>Paid</th>
                            <th>Pending</th>
                            <th>Partial</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fee_report as $fee): ?>
                        <tr>
                            <td><?= htmlspecialchars($fee['fee_name']) ?></td>
                            <td><?= htmlspecialchars($fee['academic_year']) ?></td>
                            <td><?= $fee['student_count'] ?></td>
                            <td><?= number_format($fee['total_due'], 2) ?></td>
                            <td><?= number_format($fee['total_paid'], 2) ?></td>
                            <td><?= number_format($fee['total_pending'], 2) ?></td>
                            <td><?= $fee['paid_count'] ?></td>
                            <td><?= $fee['pending_count'] ?></td>
                            <td><?= $fee['partial_count'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($fee_report)): ?>
                        <tr>
                            <td colspan="9" class="text-center">No fee data found</td>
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
