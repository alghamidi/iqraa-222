<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Exam Report</h4>
            <a href="<?= APP_URL ?>/reports" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Reports
            </a>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Exam Name</th>
                            <th>Type</th>
                            <th>Academic Year</th>
                            <th>Subject</th>
                            <th>Students</th>
                            <th>Average Marks</th>
                            <th>Highest</th>
                            <th>Lowest</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($exam_results as $result): ?>
                        <tr>
                            <td><?= htmlspecialchars($result['exam_name']) ?></td>
                            <td><?= htmlspecialchars($result['exam_type']) ?></td>
                            <td><?= htmlspecialchars($result['academic_year']) ?></td>
                            <td><?= htmlspecialchars($result['subject_name'] ?? 'All') ?></td>
                            <td><?= $result['student_count'] ?></td>
                            <td><?= number_format($result['average_marks'] ?? 0, 2) ?></td>
                            <td><?= $result['highest_marks'] ?? 0 ?></td>
                            <td><?= $result['lowest_marks'] ?? 0 ?></td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($exam_results)): ?>
                        <tr>
                            <td colspan="8" class="text-center">No exam results found</td>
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
