<?php ob_start(); ?>
<div class="row">
    <div class="col-md-12">
        <h4 class="mb-4">Application Form Fields</h4>
        
        <div class="stat-card mb-4">
            <h5 class="mb-3">Add New Field</h5>
            <form method="POST" action="<?= APP_URL ?>/application-forms/fields">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Field Name *</label>
                        <input type="text" name="field_name" class="form-control" required placeholder="e.g., parent_occupation">
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Field Label *</label>
                        <input type="text" name="field_label" class="form-control" required placeholder="e.g., Parent Occupation">
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Field Type *</label>
                        <select name="field_type" class="form-select" required>
                            <option value="text">Text</option>
                            <option value="email">Email</option>
                            <option value="number">Number</option>
                            <option value="date">Date</option>
                            <option value="select">Select</option>
                            <option value="textarea">Textarea</option>
                            <option value="file">File Upload</option>
                            <option value="checkbox">Checkbox</option>
                            <option value="radio">Radio</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Field Options</label>
                        <input type="text" name="field_options" class="form-control" placeholder="For select/radio: option1,option2,option3">
                        <small class="text-muted">Comma-separated values for select/radio fields</small>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Order</label>
                        <input type="number" name="order_index" class="form-control" value="0">
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="form-check">
                            <input type="checkbox" name="is_required" class="form-check-input" id="is_required">
                            <label class="form-check-label" for="is_required">Required</label>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Validation Rules</label>
                    <input type="text" name="validation_rules" class="form-control" placeholder="e.g., min:3,max:50">
                    <small class="text-muted">Optional validation rules</small>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Field
                </button>
            </form>
        </div>
        
        <div class="stat-card">
            <h5 class="mb-3">Existing Fields</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Label</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Required</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($form_fields as $field): ?>
                        <tr>
                            <td><?= $field['order_index'] ?></td>
                            <td><?= htmlspecialchars($field['field_label']) ?></td>
                            <td><?= htmlspecialchars($field['field_name']) ?></td>
                            <td><?= ucfirst($field['field_type']) ?></td>
                            <td>
                                <span class="badge bg-<?= $field['is_required'] ? 'success' : 'secondary' ?>">
                                    <?= $field['is_required'] ? 'Yes' : 'No' ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?= $field['status'] === 'active' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($field['status']) ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="<?= APP_URL ?>/application-forms/fields/delete/<?= $field['id'] ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($form_fields)): ?>
                        <tr>
                            <td colspan="7" class="text-center">No custom fields found</td>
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
