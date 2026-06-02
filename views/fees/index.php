<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Student Fees</h4>
            <div>
                <a href="<?= APP_URL ?>/fees/structures" class="btn btn-info">
                    <i class="fas fa-cog"></i> Fee Structures
                </a>
                <a href="<?= APP_URL ?>/fees/payments" class="btn btn-success">
                    <i class="fas fa-dollar-sign"></i> Payments
                </a>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Fee Name</th>
                            <th>Amount Due</th>
                            <th>Amount Paid</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($student_fees as $fee): ?>
                        <tr>
                            <td><?= htmlspecialchars($fee['student_name']) ?></td>
                            <td><?= htmlspecialchars($fee['fee_name']) ?></td>
                            <td><?= number_format($fee['amount_due'], 2) ?></td>
                            <td><?= number_format($fee['amount_paid'], 2) ?></td>
                            <td><?= number_format($fee['balance'], 2) ?></td>
                            <td>
                                <span class="badge bg-<?= $fee['status'] === 'paid' ? 'success' : ($fee['status'] === 'partial' ? 'warning' : 'danger') ?>">
                                    <?= ucfirst($fee['status']) ?>
                                </span>
                            </td>
                            <td><?= $fee['due_date'] ?? '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($student_fees)): ?>
                        <tr>
                            <td colspan="7" class="text-center">No fee records found</td>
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
