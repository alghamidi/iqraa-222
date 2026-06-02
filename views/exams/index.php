<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Exams Management</h4>
            <a href="<?= APP_URL ?>/exams/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Exam
            </a>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Academic Year</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Total Marks</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($exams as $exam): ?>
                        <tr>
                            <td><?= htmlspecialchars($exam['name']) ?></td>
                            <td><?= htmlspecialchars($exam['exam_type']) ?></td>
                            <td><?= htmlspecialchars($exam['academic_year']) ?></td>
                            <td><?= $exam['start_date'] ?></td>
                            <td><?= $exam['end_date'] ?></td>
                            <td><?= $exam['total_marks'] ?></td>
                            <td>
                                <span class="badge bg-<?= $exam['status'] === 'completed' ? 'success' : ($exam['status'] === 'ongoing' ? 'warning' : 'info') ?>">
                                    <?= ucfirst($exam['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= APP_URL ?>/exams/edit/<?= $exam['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="<?= APP_URL ?>/exams/delete/<?= $exam['id'] ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($exams)): ?>
                        <tr>
                            <td colspan="8" class="text-center">No exams found</td>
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
