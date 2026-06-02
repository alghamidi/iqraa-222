<?php ob_start(); ?>
<style>
    @media print {
        @page {
            size: A4;
            margin: 10mm;
        }
        body {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .no-print {
            display: none !important;
        }
        .print-only {
            display: block !important;
        }
        .stat-card {
            box-shadow: none !important;
            border: 1px solid #000 !important;
        }
        table {
            border-collapse: collapse !important;
        }
        th, td {
            border: 1px solid #000 !important;
            padding: 8px !important;
        }
        .badge {
            border: 1px solid #000 !important;
        }
    }
    .print-only {
        display: none;
    }
</style>

<div class="row no-print">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Report Sheet - <?= htmlspecialchars($report_sheet['student_name']) ?></h4>
            <div>
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print"></i> Print (A4)
                </button>
                <a href="<?= APP_URL ?>/report-sheets" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>
</div>

<div class="print-container" style="max-width: 210mm; margin: 0 auto;">
    <!-- School Header -->
    <div class="text-center mb-4">
        <h2 style="margin: 0; font-size: 24px; font-weight: bold;">END OF SEMESTER REPORT</h2>
        <p style="margin: 5px 0; font-size: 14px;">Academic Year: <?= htmlspecialchars($report_sheet['academic_year']) ?> | Term: <?= htmlspecialchars($report_sheet['term']) ?></p>
    </div>
    
    <div class="stat-card mb-4">
        <div class="row">
            <div class="col-md-6">
                <h5 style="border-bottom: 2px solid #000; padding-bottom: 5px;">Student Information</h5>
                <table class="table table-sm">
                    <tr>
                        <th style="width: 40%;">Name:</th>
                        <td><?= htmlspecialchars($report_sheet['student_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Admission No:</th>
                        <td><?= htmlspecialchars($report_sheet['admission_number']) ?></td>
                    </tr>
                    <tr>
                        <th>Class:</th>
                        <td><?= htmlspecialchars($report_sheet['class_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Program:</th>
                        <td><?= htmlspecialchars($report_sheet['program_name']) ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h5 style="border-bottom: 2px solid #000; padding-bottom: 5px;">Report Summary</h5>
                <table class="table table-sm">
                    <tr>
                        <th style="width: 50%;">Total Marks:</th>
                        <td><?= $report_sheet['total_marks_obtained'] ?> / <?= $report_sheet['total_marks_possible'] ?></td>
                    </tr>
                    <tr>
                        <th>Average Score:</th>
                        <td><?= number_format($report_sheet['average_score'], 2) ?>%</td>
                    </tr>
                    <tr>
                        <th>Overall Grade:</th>
                        <td>
                            <span class="badge bg-<?= in_array($report_sheet['overall_grade'], ['A', 'B']) ? 'success' : (in_array($report_sheet['overall_grade'], ['C', 'D']) ? 'warning' : 'danger') ?>">
                                <?= $report_sheet['overall_grade'] ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Position:</th>
                        <td><?= $report_sheet['position_in_class'] ?? 'N/A' ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <h5 class="mb-4" style="border-bottom: 2px solid #000; padding-bottom: 5px;">Subject Results</h5>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="width: 25%;">Subject</th>
                        <th style="width: 10%;">Code</th>
                        <th style="width: 10%;">Marks Obtained</th>
                        <th style="width: 10%;">Total Marks</th>
                        <th style="width: 10%;">Percentage</th>
                        <th style="width: 10%;">Grade</th>
                        <th style="width: 25%;">Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($report_items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['subject_name']) ?></td>
                        <td><?= htmlspecialchars($item['subject_code']) ?></td>
                        <td><?= $item['marks_obtained'] ?></td>
                        <td><?= $item['total_marks'] ?></td>
                        <td><?= $item['total_marks'] > 0 ? number_format(($item['marks_obtained'] / $item['total_marks']) * 100, 2) : 0 ?>%</td>
                        <td>
                            <span class="badge bg-<?= in_array($item['grade'], ['A', 'B']) ? 'success' : (in_array($item['grade'], ['C', 'D']) ? 'warning' : 'danger') ?>">
                                <?= $item['grade'] ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($item['remarks'] ?? '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($report_items)): ?>
                    <tr>
                        <td colspan="7" class="text-center">No subject results found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($report_sheet['remarks']): ?>
        <div class="mt-4">
            <h5 style="border-bottom: 2px solid #000; padding-bottom: 5px;">Teacher's Remarks</h5>
            <p style="padding: 10px; border: 1px solid #ddd; background-color: #f9f9f9;"><?= htmlspecialchars($report_sheet['remarks']) ?></p>
        </div>
        <?php endif; ?>
        
        <!-- Signature Section -->
        <div class="mt-5 pt-4" style="border-top: 2px solid #000;">
            <div class="row">
                <div class="col-md-4 text-center">
                    <div style="height: 60px;"></div>
                    <hr style="border: 1px solid #000;">
                    <p style="margin: 0; font-size: 12px;">Class Teacher's Signature</p>
                </div>
                <div class="col-md-4 text-center">
                    <div style="height: 60px;"></div>
                    <hr style="border: 1px solid #000;">
                    <p style="margin: 0; font-size: 12px;">Head Teacher's Signature</p>
                </div>
                <div class="col-md-4 text-center">
                    <div style="height: 60px;"></div>
                    <hr style="border: 1px solid #000;">
                    <p style="margin: 0; font-size: 12px;">Principal's Signature</p>
                </div>
            </div>
        </div>
        
        <!-- Date Section -->
        <div class="mt-4 text-center">
            <p style="font-size: 12px;">Date: <?= date('F j, Y') ?></p>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
