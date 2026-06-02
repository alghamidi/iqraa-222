<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Classes Management</h4>
            <a href="<?= APP_URL ?>/classes/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Class
            </a>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Section</th>
                            <th>Program</th>
                            <th>Academic Year</th>
                            <th>Class Teacher</th>
                            <th>Capacity</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($classes as $class): ?>
                        <tr>
                            <td><?= htmlspecialchars($class['name']) ?></td>
                            <td><?= htmlspecialchars($class['section']) ?></td>
                            <td><?= htmlspecialchars($class['program_name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($class['academic_year']) ?></td>
                            <td><?= htmlspecialchars($class['teacher_name'] ?? 'Not Assigned') ?></td>
                            <td><?= $class['capacity'] ?></td>
                            <td>
                                <span class="badge bg-<?= $class['status'] === 'active' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($class['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= APP_URL ?>/classes/edit/<?= $class['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="<?= APP_URL ?>/classes/delete/<?= $class['id'] ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($classes)): ?>
                        <tr>
                            <td colspan="8" class="text-center">No classes found</td>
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
