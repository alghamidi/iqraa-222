<?php ob_start(); ?>
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Edit Exam</h4>
            <a href="<?= APP_URL ?>/exams" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        
        <div class="stat-card">
            <form method="POST" action="<?= APP_URL ?>/exams/update/<?= $exam['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="mb-3">
                    <label class="form-label">Exam Name *</label>
                    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($exam['name']) ?>">
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Exam Type *</label>
                        <select name="exam_type" class="form-select" required>
                            <option value="mid-term" <?= $exam['exam_type'] === 'mid-term' ? 'selected' : '' ?>>Mid-Term</option>
                            <option value="final" <?= $exam['exam_type'] === 'final' ? 'selected' : '' ?>>Final</option>
                            <option value="quiz" <?= $exam['exam_type'] === 'quiz' ? 'selected' : '' ?>>Quiz</option>
                            <option value="assignment" <?= $exam['exam_type'] === 'assignment' ? 'selected' : '' ?>>Assignment</option>
                            <option value="practical" <?= $exam['exam_type'] === 'practical' ? 'selected' : '' ?>>Practical</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Academic Year *</label>
                        <input type="text" name="academic_year" class="form-control" required value="<?= htmlspecialchars($exam['academic_year']) ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Start Date *</label>
                        <input type="date" name="start_date" class="form-control" required value="<?= $exam['start_date'] ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">End Date *</label>
                        <input type="date" name="end_date" class="form-control" required value="<?= $exam['end_date'] ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Marks *</label>
                        <input type="number" name="total_marks" class="form-control" required value="<?= $exam['total_marks'] ?>" min="1">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Passing Marks *</label>
                        <input type="number" name="passing_marks" class="form-control" required value="<?= $exam['passing_marks'] ?>" min="1">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="upcoming" <?= $exam['status'] === 'upcoming' ? 'selected' : '' ?>>Upcoming</option>
                        <option value="ongoing" <?= $exam['status'] === 'ongoing' ? 'selected' : '' ?>>Ongoing</option>
                        <option value="completed" <?= $exam['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Exam
                    </button>
                    <a href="<?= APP_URL ?>/exams" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
