<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Attendance Report</h4>
            <a href="<?= APP_URL ?>/reports" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Reports
            </a>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Admission No</th>
                            <th>Student Name</th>
                            <th>Class</th>
                            <th>Present</th>
                            <th>Absent</th>
                            <th>Total Days</th>
                            <th>Attendance %</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendance_report as $att): ?>
                        <tr>
                            <td><?= htmlspecialchars($att['admission_number']) ?></td>
                            <td><?= htmlspecialchars($att['student_name']) ?></td>
                            <td><?= htmlspecialchars($att['class_name']) ?></td>
                            <td><?= $att['present_count'] ?></td>
                            <td><?= $att['absent_count'] ?></td>
                            <td><?= $att['total_days'] ?></td>
                            <td>
                                <span class="badge bg-<?= $att['attendance_percentage'] >= 75 ? 'success' : 'danger' ?>">
                                    <?= $att['attendance_percentage'] ?>%
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($attendance_report)): ?>
                        <tr>
                            <td colspan="7" class="text-center">No attendance data found</td>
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
