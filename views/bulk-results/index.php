<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Bulk Result Import</h4>
            <a href="<?= APP_URL ?>/report-sheets" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Report Sheets
            </a>
        </div>
        
        <?php if (Session::hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= Session::getFlash('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (Session::hasFlash('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= Session::getFlash('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="stat-card mb-4">
            <h5 class="mb-4">Upload Results File</h5>
            <form method="POST" action="<?= APP_URL ?>/bulk-results/import" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Class *</label>
                        <select name="class_id" class="form-select" required>
                            <option value="">Select Class</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= $class['id'] ?>"><?= htmlspecialchars($class['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Exam *</label>
                        <select name="exam_id" class="form-select" required>
                            <option value="">Select Exam</option>
                            <?php foreach ($exams as $exam): ?>
                                <option value="<?= $exam['id'] ?>"><?= htmlspecialchars($exam['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Academic Year *</label>
                        <input type="text" name="academic_year" class="form-control" required placeholder="2023/2024">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Term *</label>
                        <select name="term" class="form-select" required>
                            <option value="">Select Term</option>
                            <option value="First Term">First Term</option>
                            <option value="Second Term">Second Term</option>
                            <option value="Third Term">Third Term</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Result File (CSV) *</label>
                    <input type="file" name="result_file" class="form-control" accept=".csv" required>
                    <small class="text-muted">Upload CSV file with columns: admission_number, subject_id, marks_obtained, total_marks</small>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Import Results
                </button>
            </form>
        </div>
        
        <div class="stat-card">
            <h5 class="mb-4">CSV Format Instructions</h5>
            <div class="alert alert-info">
                <strong>CSV File Format:</strong><br>
                The CSV file should have the following columns in order:<br>
                <code>admission_number, subject_id, marks_obtained, total_marks</code>
            </div>
            
            <h6>Example CSV:</h6>
            <pre class="bg-light p-3">admission_number,subject_id,marks_obtained,total_marks
STU001,1,85,100
STU001,2,72,100
STU002,1,90,100
STU002,2,65,100</pre>
            
            <h6 class="mt-4">Steps:</h6>
            <ol>
                <li>Select the class and exam for which you're importing results</li>
                <li>Enter the academic year and term</li>
                <li>Upload the CSV file with student results</li>
                <li>Click "Import Results" to process the file</li>
                <li>Results will be automatically saved to the database</li>
            </ol>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
