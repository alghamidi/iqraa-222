<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Child Details</h4>
            <a href="<?= APP_URL ?>/parent" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
        
        <div class="stat-card mb-4">
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 120px; height: 120px; font-size: 48px;">
                        <?= strtoupper(substr($child['student_name'], 0, 1)) ?>
                    </div>
                    <h5><?= htmlspecialchars($child['student_name']) ?></h5>
                    <p class="text-muted mb-0"><?= htmlspecialchars($child['admission_number']) ?></p>
                </div>
                
                <div class="col-md-8">
                    <h5 class="mb-3">Academic Information</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Class</th>
                            <td><?= htmlspecialchars($child['class_name']) ?></td>
                        </tr>
                        <tr>
                            <th>Program</th>
                            <td><?= htmlspecialchars($child['program_name']) ?></td>
                        </tr>
                        <tr>
                            <th>Department</th>
                            <td><?= htmlspecialchars($child['department_name'] ?? 'N/A') ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= htmlspecialchars($child['student_email'] ?? 'N/A') ?></td>
                        </tr>
                        <tr>
                            <th>Admission Date</th>
                            <td><?= htmlspecialchars($child['admission_date']) ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="stat-card">
                    <h5 class="mb-4">Attendance Record</h5>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($attendance as $att): ?>
                                <tr>
                                    <td><?= $att['date'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= $att['status'] === 'present' ? 'success' : ($att['status'] === 'absent' ? 'danger' : 'warning') ?>">
                                            <?= ucfirst($att['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($att['remarks'] ?? '-') ?></td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($attendance)): ?>
                                <tr>
                                    <td colspan="3" class="text-center">No attendance records</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="stat-card">
                    <h5 class="mb-4">Exam Results</h5>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Exam</th>
                                    <th>Subject</th>
                                    <th>Marks</th>
                                    <th>Grade</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($results as $result): ?>
                                <tr>
                                    <td><?= htmlspecialchars($result['exam_name']) ?></td>
                                    <td><?= htmlspecialchars($result['subject_name']) ?></td>
                                    <td><?= $result['marks_obtained'] ?>/<?= $result['total_marks'] ?></td>
                                    <td><span class="badge bg-<?= $result['grade'] === 'A' || $result['grade'] === 'B' ? 'success' : 'warning' ?>"><?= $result['grade'] ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($results)): ?>
                                <tr>
                                    <td colspan="4" class="text-center">No results available</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="stat-card">
            <h5 class="mb-4">Fee Status</h5>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Fee Name</th>
                            <th>Amount Due</th>
                            <th>Amount Paid</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fees as $fee): ?>
                        <tr>
                            <td><?= htmlspecialchars($fee['fee_name']) ?></td>
                            <td><?= number_format($fee['amount_due'], 2) ?></td>
                            <td><?= number_format($fee['amount_paid'], 2) ?></td>
                            <td><?= number_format($fee['balance'], 2) ?></td>
                            <td>
                                <span class="badge bg-<?= $fee['status'] === 'paid' ? 'success' : ($fee['status'] === 'partial' ? 'warning' : 'danger') ?>">
                                    <?= ucfirst($fee['status']) ?>
                                </span>
                            </td>
                            <td><?= $fee['due_date'] ?? '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($fees)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No fee records</td>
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
