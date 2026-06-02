<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Report Sheets</h4>
            <a href="<?= APP_URL ?>/report-sheets/generate" class="btn btn-primary">
                <i class="fas fa-plus"></i> Generate Report Sheet
            </a>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Admission No</th>
                            <th>Class</th>
                            <th>Academic Year</th>
                            <th>Term</th>
                            <th>Average</th>
                            <th>Grade</th>
                            <th>Generated At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($report_sheets as $sheet): ?>
                        <tr>
                            <td><?= htmlspecialchars($sheet['student_name']) ?></td>
                            <td><?= htmlspecialchars($sheet['admission_number']) ?></td>
                            <td><?= htmlspecialchars($sheet['class_name']) ?></td>
                            <td><?= htmlspecialchars($sheet['academic_year']) ?></td>
                            <td><?= htmlspecialchars($sheet['term']) ?></td>
                            <td><?= number_format($sheet['average_score'], 2) ?>%</td>
                            <td>
                                <span class="badge bg-<?= in_array($sheet['overall_grade'], ['A', 'B']) ? 'success' : (in_array($sheet['overall_grade'], ['C', 'D']) ? 'warning' : 'danger') ?>">
                                    <?= $sheet['overall_grade'] ?>
                                </span>
                            </td>
                            <td><?= $sheet['generated_at'] ?></td>
                            <td>
                                <a href="<?= APP_URL ?>/report-sheets/view/<?= $sheet['id'] ?>" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($report_sheets)): ?>
                        <tr>
                            <td colspan="9" class="text-center">No report sheets found</td>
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
