<?php ob_start(); ?>
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Generate Report Sheet</h4>
            <a href="<?= APP_URL ?>/report-sheets" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        
        <div class="stat-card">
            <form method="POST" action="<?= APP_URL ?>/report-sheets/generate">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="mb-3">
                    <label class="form-label">Class *</label>
                    <select name="class_id" class="form-select" required>
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $class): ?>
                        <option value="<?= $class['id'] ?>">
                            <?= htmlspecialchars($class['name']) ?> (<?= $class['academic_year'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Academic Year *</label>
                        <input type="text" name="academic_year" class="form-control" required placeholder="e.g., 2024/2025" value="<?= date('Y') . '/' . (date('Y') + 1) ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Term *</label>
                        <select name="term" class="form-select" required>
                            <option value="First Term">First Term</option>
                            <option value="Second Term">Second Term</option>
                            <option value="Third Term">Third Term</option>
                        </select>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> This will generate report sheets for all students in the selected class by collating their exam results for all subjects.
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-file-alt"></i> Generate Report Sheets
                </button>
            </form>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
