<?php ob_start(); ?>
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Edit Class</h4>
            <a href="<?= APP_URL ?>/classes" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        
        <div class="stat-card">
            <form method="POST" action="<?= APP_URL ?>/classes/update/<?= $class['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Class Name *</label>
                        <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($class['name']) ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Section</label>
                        <input type="text" name="section" class="form-control" value="<?= htmlspecialchars($class['section']) ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Program</label>
                        <select name="program_id" class="form-select">
                            <option value="">Select Program</option>
                            <?php foreach ($programs as $program): ?>
                            <option value="<?= $program['id'] ?>" <?= $class['program_id'] == $program['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($program['name']) ?> (<?= $program['code'] ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Academic Year *</label>
                        <input type="text" name="academic_year" class="form-control" required value="<?= htmlspecialchars($class['academic_year']) ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Class Teacher</label>
                        <select name="class_teacher_id" class="form-select">
                            <option value="">Select Teacher</option>
                            <?php foreach ($teachers as $teacher): ?>
                            <option value="<?= $teacher['id'] ?>" <?= $class['class_teacher_id'] == $teacher['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?> (<?= $teacher['employee_id'] ?? '' ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" name="capacity" class="form-control" value="<?= $class['capacity'] ?>" min="1">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" <?= $class['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $class['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Class
                    </button>
                    <a href="<?= APP_URL ?>/classes" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
