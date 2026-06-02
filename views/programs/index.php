<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Programs Management</h4>
            <a href="<?= APP_URL ?>/programs/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Program
            </a>
        </div>
        
        <div class="stat-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Department</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($programs as $program): ?>
                        <tr>
                            <td><?= htmlspecialchars($program['name']) ?></td>
                            <td><?= htmlspecialchars($program['code']) ?></td>
                            <td><?= htmlspecialchars($program['department_name'] ?? 'N/A') ?></td>
                            <td><?= $program['duration_years'] ?> Years</td>
                            <td>
                                <span class="badge bg-<?= $program['status'] === 'active' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($program['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= APP_URL ?>/programs/edit/<?= $program['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="<?= APP_URL ?>/programs/delete/<?= $program['id'] ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($programs)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No programs found</td>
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
