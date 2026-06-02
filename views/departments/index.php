<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Departments Management</h4>
            <a href="<?= APP_URL ?>/departments/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Department
            </a>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Faculty</th>
                            <th>Head</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($departments as $department): ?>
                        <tr>
                            <td><?= htmlspecialchars($department['name']) ?></td>
                            <td><?= htmlspecialchars($department['code']) ?></td>
                            <td><?= htmlspecialchars($department['faculty_name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($department['head_name'] ?? 'Not Assigned') ?></td>
                            <td>
                                <span class="badge bg-<?= $department['status'] === 'active' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($department['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= APP_URL ?>/departments/edit/<?= $department['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="<?= APP_URL ?>/departments/delete/<?= $department['id'] ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($departments)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No departments found</td>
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
