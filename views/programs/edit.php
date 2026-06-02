<?php ob_start(); ?>
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Edit Program</h4>
            <a href="<?= APP_URL ?>/programs" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        
        <div class="stat-card">
            <form method="POST" action="<?= APP_URL ?>/programs/update/<?= $program['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Program Name *</label>
                        <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($program['name']) ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Code *</label>
                        <input type="text" name="code" class="form-control" required value="<?= htmlspecialchars($program['code']) ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Department</label>
                        <select name="department_id" class="form-select">
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $department): ?>
                            <option value="<?= $department['id'] ?>" <?= $program['department_id'] == $department['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($department['name']) ?> (<?= $department['faculty_name'] ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Duration (Years) *</label>
                        <input type="number" name="duration_years" class="form-control" required value="<?= $program['duration_years'] ?>" min="1" max="10">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($program['description']) ?></textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" <?= $program['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $program['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Program
                    </button>
                    <a href="<?= APP_URL ?>/programs" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
