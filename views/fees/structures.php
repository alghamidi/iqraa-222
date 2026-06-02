<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Fee Structures</h4>
            <a href="<?= APP_URL ?>/fees" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Fees
            </a>
        </div>
        
        <div class="stat-card mb-4">
            <h5 class="mb-3">Add New Fee Structure</h5>
            <form method="POST" action="<?= APP_URL ?>/fees/structures">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fee Name *</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g., Tuition Fee">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Amount *</label>
                        <input type="number" name="amount" class="form-control" required step="0.01" min="0">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Academic Year *</label>
                        <input type="text" name="academic_year" class="form-control" required placeholder="e.g., 2024/2025">
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Program</label>
                        <select name="program_id" class="form-select">
                            <option value="">All Programs</option>
                            <?php foreach ($programs as $program): ?>
                            <option value="<?= $program['id'] ?>">
                                <?= htmlspecialchars($program['name']) ?> (<?= $program['code'] ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Class</label>
                        <select name="class_id" class="form-select">
                            <option value="">All Classes</option>
                            <?php foreach ($classes as $class): ?>
                            <option value="<?= $class['id'] ?>">
                                <?= htmlspecialchars($class['name']) ?> (<?= $class['academic_year'] ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="due_date" class="form-control">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Add Fee Structure
                </button>
            </form>
        </div>
        
        <div class="stat-card">
            <h5 class="mb-3">Existing Fee Structures</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Amount</th>
                            <th>Academic Year</th>
                            <th>Program</th>
                            <th>Class</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fee_structures as $structure): ?>
                        <tr>
                            <td><?= htmlspecialchars($structure['name']) ?></td>
                            <td><?= number_format($structure['amount'], 2) ?></td>
                            <td><?= htmlspecialchars($structure['academic_year']) ?></td>
                            <td><?= htmlspecialchars($structure['program_name'] ?? 'All') ?></td>
                            <td><?= htmlspecialchars($structure['class_name'] ?? 'All') ?></td>
                            <td>
                                <span class="badge bg-<?= $structure['status'] === 'active' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($structure['status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($fee_structures)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No fee structures found</td>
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
