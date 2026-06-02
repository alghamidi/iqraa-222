<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Faculties Management</h4>
            <a href="<?= APP_URL ?>/faculties/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Faculty
            </a>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Dean</th>
                            <th>Departments</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($faculties as $faculty): ?>
                        <tr>
                            <td><?= htmlspecialchars($faculty['name']) ?></td>
                            <td><?= htmlspecialchars($faculty['code']) ?></td>
                            <td><?= htmlspecialchars($faculty['dean_name'] ?? 'Not Assigned') ?></td>
                            <td><?= $faculty['department_count'] ?></td>
                            <td>
                                <span class="badge bg-<?= $faculty['status'] === 'active' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($faculty['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= APP_URL ?>/faculties/edit/<?= $faculty['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="<?= APP_URL ?>/faculties/delete/<?= $faculty['id'] ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($faculties)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No faculties found</td>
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
