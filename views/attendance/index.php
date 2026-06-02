<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Attendance Management</h4>
            <a href="<?= APP_URL ?>/attendance/mark" class="btn btn-primary">
                <i class="fas fa-check-circle"></i> Mark Attendance
            </a>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Student</th>
                            <th>Admission No</th>
                            <th>Class</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendance as $att): ?>
                        <tr>
                            <td><?= $att['date'] ?></td>
                            <td><?= htmlspecialchars($att['student_name']) ?></td>
                            <td><?= htmlspecialchars($att['admission_number']) ?></td>
                            <td><?= htmlspecialchars($att['class_name']) ?></td>
                            <td>
                                <span class="badge bg-<?= $att['status'] === 'present' ? 'success' : ($att['status'] === 'absent' ? 'danger' : 'warning') ?>">
                                    <?= ucfirst($att['status']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($att['remarks'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($attendance)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No attendance records found</td>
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
