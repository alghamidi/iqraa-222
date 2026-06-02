<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Review Application - <?= htmlspecialchars($application['application_number']) ?></h4>
            <a href="<?= APP_URL ?>/application-forms/applications" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        
        <div class="stat-card mb-4">
            <h5 class="mb-4">Applicant Information</h5>
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-sm">
                        <tr>
                            <th>Application No:</th>
                            <td><?= htmlspecialchars($application['application_number']) ?></td>
                        </tr>
                        <tr>
                            <th>Full Name:</th>
                            <td><?= htmlspecialchars($application['first_name'] . ' ' . $application['last_name']) ?></td>
                        </tr>
                        <tr>
                            <th>Date of Birth:</th>
                            <td><?= $application['date_of_birth'] ?? 'N/A' ?></td>
                        </tr>
                        <tr>
                            <th>Gender:</th>
                            <td><?= ucfirst($application['gender'] ?? 'N/A') ?></td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td><?= htmlspecialchars($application['email'] ?? 'N/A') ?></td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td><?= htmlspecialchars($application['phone'] ?? 'N/A') ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm">
                        <tr>
                            <th>Address:</th>
                            <td><?= htmlspecialchars($application['address'] ?? 'N/A') ?></td>
                        </tr>
                        <tr>
                            <th>Parent Name:</th>
                            <td><?= htmlspecialchars($application['parent_name'] ?? 'N/A') ?></td>
                        </tr>
                        <tr>
                            <th>Parent Phone:</th>
                            <td><?= htmlspecialchars($application['parent_phone'] ?? 'N/A') ?></td>
                        </tr>
                        <tr>
                            <th>Parent Email:</th>
                            <td><?= htmlspecialchars($application['parent_email'] ?? 'N/A') ?></td>
                        </tr>
                        <tr>
                            <th>Previous School:</th>
                            <td><?= htmlspecialchars($application['previous_school'] ?? 'N/A') ?></td>
                        </tr>
                        <tr>
                            <th>Program:</th>
                            <td><?= htmlspecialchars($application['program_name'] ?? 'N/A') ?></td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <?php if ($application['form_data']): ?>
            <div class="mt-4">
                <h5>Additional Information</h5>
                <?php 
                $form_data = json_decode($application['form_data'], true);
                if ($form_data): 
                ?>
                <table class="table table-sm">
                    <?php foreach ($form_data as $key => $value): ?>
                    <tr>
                        <th><?= ucfirst(str_replace('_', ' ', $key)) ?>:</th>
                        <td><?= htmlspecialchars($value) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="stat-card">
            <h5 class="mb-4">Update Application Status</h5>
            <form method="POST" action="<?= APP_URL ?>/application-forms/update/<?= $application['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status *</label>
                        <select name="status" class="form-select" required>
                            <option value="pending" <?= $application['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="under_review" <?= $application['status'] === 'under_review' ? 'selected' : '' ?>>Under Review</option>
                            <option value="approved" <?= $application['status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                            <option value="rejected" <?= $application['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                            <option value="admitted" <?= $application['status'] === 'admitted' ? 'selected' : '' ?>>Admitted</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Status
                </button>
            </form>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
