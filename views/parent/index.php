<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <h4 class="mb-4">Parent Dashboard</h4>
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Welcome, <?= $parent['full_name'] ?>! Track your children's progress here.
        </div>
        
        <div class="stat-card mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1">Registration Token</h5>
                    <p class="text-muted mb-0">Purchase a token to apply for admission</p>
                </div>
                <form method="POST" action="<?= APP_URL ?>/registration-tokens/purchase" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-shopping-cart"></i> Purchase Token
                    </button>
                </form>
            </div>
        </div>
        
        <?php if (empty($children)): ?>
            <div class="stat-card">
                <div class="text-center py-5">
                    <i class="fas fa-user-friends fa-4x text-muted mb-3"></i>
                    <h5>No Children Associated</h5>
                    <p class="text-muted">No children are currently associated with your account. Please contact the school administration.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($children as $child): ?>
                    <div class="col-md-6 mb-4">
                        <div class="stat-card">
                            <div class="d-flex align-items-center mb-3">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; font-size: 24px;">
                                    <?= strtoupper(substr($child['student_name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?= htmlspecialchars($child['student_name']) ?></h5>
                                    <p class="text-muted mb-0"><?= htmlspecialchars($child['admission_number']) ?></p>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-4 text-center">
                                    <h6 class="text-muted small">Class</h6>
                                    <p class="fw-bold mb-0"><?= htmlspecialchars($child['class_name']) ?></p>
                                </div>
                                <div class="col-4 text-center">
                                    <h6 class="text-muted small">Program</h6>
                                    <p class="fw-bold mb-0"><?= htmlspecialchars($child['program_name']) ?></p>
                                </div>
                                <div class="col-4 text-center">
                                    <h6 class="text-muted small">Attendance</h6>
                                    <p class="fw-bold mb-0">
                                        <?php 
                                        $att = $attendance_summary[$child['id']] ?? ['present' => 0, 'total' => 0];
                                        $percentage = $att['total'] > 0 ? round(($att['present'] / $att['total']) * 100, 0) : 0;
                                        echo $percentage . '%';
                                        ?>
                                    </p>
                                </div>
                            </div>
                            
                            <a href="<?= APP_URL ?>/parent/child/<?= $child['id'] ?>" class="btn btn-primary w-100">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-6 mb-4">
                    <div class="stat-card">
                        <h5 class="mb-4">Recent Results</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Exam</th>
                                        <th>Subject</th>
                                        <th>Marks</th>
                                        <th>Grade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_results as $result): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($result['admission_number']) ?></td>
                                        <td><?= htmlspecialchars($result['exam_name']) ?></td>
                                        <td><?= htmlspecialchars($result['subject_name']) ?></td>
                                        <td><?= $result['marks_obtained'] ?>/<?= $result['total_marks'] ?></td>
                                        <td><span class="badge bg-<?= $result['grade'] === 'A' || $result['grade'] === 'B' ? 'success' : 'warning' ?>"><?= $result['grade'] ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    
                                    <?php if (empty($recent_results)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No results available</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="stat-card">
                        <h5 class="mb-4">Fee Status</h5>
                        <?php foreach ($children as $child): ?>
                            <div class="mb-3 pb-3 border-bottom">
                                <h6 class="mb-2"><?= htmlspecialchars($child['student_name']) ?></h6>
                                <?php 
                                $child_fees = $fee_status[$child['id']] ?? [];
                                $pending = 0;
                                $paid = 0;
                                foreach ($child_fees as $fee) {
                                    if ($fee['status'] === 'paid') $paid++;
                                    else $pending++;
                                }
                                ?>
                                <div class="d-flex justify-content-between">
                                    <span class="text-success"><i class="fas fa-check-circle"></i> Paid: <?= $paid ?></span>
                                    <span class="text-warning"><i class="fas fa-clock"></i> Pending: <?= $pending ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="stat-card">
                        <h5 class="mb-4">Report Sheets</h5>
                        <?php foreach ($children as $child): ?>
                            <div class="mb-4 pb-4 border-bottom">
                                <h6 class="mb-3"><?= htmlspecialchars($child['student_name']) ?></h6>
                                <?php 
                                $child_sheets = $report_sheets[$child['id']] ?? [];
                                if (!empty($child_sheets)): 
                                ?>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Academic Year</th>
                                                <th>Term</th>
                                                <th>Average</th>
                                                <th>Grade</th>
                                                <th>Generated</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($child_sheets as $sheet): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($sheet['academic_year']) ?></td>
                                                <td><?= htmlspecialchars($sheet['term']) ?></td>
                                                <td><?= number_format($sheet['average_score'], 2) ?>%</td>
                                                <td>
                                                    <span class="badge bg-<?= in_array($sheet['overall_grade'], ['A', 'B']) ? 'success' : (in_array($sheet['overall_grade'], ['C', 'D']) ? 'warning' : 'danger') ?>">
                                                        <?= $sheet['overall_grade'] ?>
                                                    </span>
                                                </td>
                                                <td><?= date('M d, Y', strtotime($sheet['generated_at'])) ?></td>
                                                <td>
                                                    <a href="<?= APP_URL ?>/report-sheets/view/<?= $sheet['id'] ?>" class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php else: ?>
                                <p class="text-muted">No report sheets generated yet.</p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
