<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Mark Attendance</h4>
            <a href="<?= APP_URL ?>/attendance" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        
        <div class="stat-card">
            <form method="POST" action="<?= APP_URL ?>/attendance">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Class *</label>
                        <select name="class_id" class="form-select" required onchange="loadStudents(this.value)">
                            <option value="">Select Class</option>
                            <?php foreach ($classes as $class): ?>
                            <option value="<?= $class['id'] ?>">
                                <?= htmlspecialchars($class['name']) ?> (<?= $class['academic_year'] ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Date *</label>
                        <input type="date" name="date" class="form-control" required value="<?= date('Y-m-d') ?>">
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="button" class="btn btn-primary w-100" onclick="loadStudents()">
                            <i class="fas fa-users"></i> Load Students
                        </button>
                    </div>
                </div>
                
                <div id="students-container" class="mt-4" style="display: none;">
                    <h5 class="mb-3">Students</h5>
                    <div id="students-list"></div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Save Attendance
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function loadStudents() {
    const classId = document.querySelector('select[name="class_id"]').value;
    if (!classId) return;
    
    fetch(`<?= APP_URL ?>/api/students?class_id=${classId}`)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('students-container');
            const list = document.getElementById('students-list');
            
            if (data.students && data.students.length > 0) {
                list.innerHTML = data.students.map(student => `
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4">
                            <strong>${student.full_name}</strong>
                            <br><small>${student.admission_number}</small>
                        </div>
                        <div class="col-md-4">
                            <select name="status_${student.id}" class="form-select">
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                                <option value="late">Late</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="remarks_${student.id}" class="form-control" placeholder="Remarks">
                        </div>
                    </div>
                `).join('');
                container.style.display = 'block';
            } else {
                list.innerHTML = '<p class="text-muted">No students found in this class.</p>';
                container.style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading students');
        });
}
</script>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
