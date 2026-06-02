<?php ob_start(); ?>
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Create New Department</h4>
            <a href="<?= APP_URL ?>/departments" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        
        <div class="stat-card">
            <form method="POST" action="<?= APP_URL ?>/departments">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Department Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Code *</label>
                        <input type="text" name="code" class="form-control" required placeholder="e.g., CS">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Faculty</label>
                    <select name="faculty_id" class="form-select">
                        <option value="">Select Faculty</option>
                        <?php foreach ($faculties as $faculty): ?>
                        <option value="<?= $faculty['id'] ?>">
                            <?= htmlspecialchars($faculty['name']) ?> (<?= $faculty['code'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Head</label>
                    <select name="head_id" class="form-select">
                        <option value="">Select Head</option>
                        <?php foreach ($users as $user): ?>
                        <option value="<?= $user['id'] ?>">
                            <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?> (<?= $user['role_name'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Create Department
                    </button>
                    <a href="<?= APP_URL ?>/departments" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
