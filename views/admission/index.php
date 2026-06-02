<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        .navbar {
            background: #4F46E5;
        }
        .form-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= APP_URL ?>">
                <i class="fas fa-graduation-cap"></i> School ERP
            </a>
        </div>
    </nav>

    <div class="container py-5">
        <?php if (!$is_admission_open): ?>
            <div class="alert alert-warning text-center">
                <h4><i class="fas fa-info-circle"></i> Admission Currently Closed</h4>
                <p><?= $admission_period ? 'Admission period: ' . htmlspecialchars($admission_period) : 'Please check back later for admission announcements.' ?></p>
                <a href="<?= APP_URL ?>" class="btn btn-primary">Back to Home</a>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="text-center mb-5">
                        <h2>Admission Application</h2>
                        <p class="text-muted"><?= $admission_period ? 'Admission Period: ' . htmlspecialchars($admission_period) : '' ?></p>
                    </div>
                    
                    <div class="form-section">
                        <form method="POST" action="<?= APP_URL ?>/admission" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> 
                                <strong>Registration Token Required:</strong> Please enter your registration token to proceed with the admission application. 
                                Purchase a token from your <a href="<?= APP_URL ?>/parent" class="alert-link">Parent Dashboard</a>.
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Registration Token *</label>
                                <input type="text" name="registration_token" class="form-control" required placeholder="Enter your token (e.g., REG-XXXX-XXXX)">
                                <small class="text-muted">This token was provided when you purchased admission access</small>
                            </div>
                            
                            <h5 class="mb-4">Personal Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">First Name *</label>
                                    <input type="text" name="first_name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Last Name *</label>
                                    <input type="text" name="last_name" class="form-control" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" name="date_of_birth" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gender</label>
                                    <select name="gender" class="form-select">
                                        <option value="">Select Gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="3"></textarea>
                            </div>
                            
                            <h5 class="mb-4 mt-4">Parent/Guardian Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Parent Name</label>
                                    <input type="text" name="parent_name" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Parent Phone</label>
                                    <input type="text" name="parent_phone" class="form-control">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Parent Email</label>
                                <input type="email" name="parent_email" class="form-control">
                            </div>
                            
                            <h5 class="mb-4 mt-4">Academic Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Academic Year</label>
                                    <input type="text" name="academic_year" class="form-control" value="<?= date('Y') ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Term</label>
                                    <select name="term" class="form-select">
                                        <option value="First Term">First Term</option>
                                        <option value="Second Term">Second Term</option>
                                        <option value="Third Term">Third Term</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Previous School</label>
                                <input type="text" name="previous_school" class="form-control">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Program</label>
                                <select name="program_id" class="form-select">
                                    <option value="">Select Program</option>
                                    <?php foreach ($programs as $program): ?>
                                        <option value="<?= $program['id'] ?>"><?= htmlspecialchars($program['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <?php if (!empty($form_fields)): ?>
                                <h5 class="mb-4 mt-4">Additional Information</h5>
                                <?php foreach ($form_fields as $field): ?>
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <?= htmlspecialchars($field['field_label']) ?>
                                            <?php if ($field['is_required']): ?> *<?php endif; ?>
                                        </label>
                                        <?php if ($field['field_type'] === 'text' || $field['field_type'] === 'email' || $field['field_type'] === 'number'): ?>
                                            <input type="<?= $field['field_type'] ?>" 
                                                   name="<?= $field['field_name'] ?>" 
                                                   class="form-control" 
                                                   <?= $field['is_required'] ? 'required' : '' ?>>
                                        <?php elseif ($field['field_type'] === 'textarea'): ?>
                                            <textarea name="<?= $field['field_name'] ?>" 
                                                      class="form-control" 
                                                      rows="3"
                                                      <?= $field['is_required'] ? 'required' : '' ?>></textarea>
                                        <?php elseif ($field['field_type'] === 'select'): ?>
                                            <select name="<?= $field['field_name'] ?>" class="form-select" <?= $field['is_required'] ? 'required' : '' ?>>
                                                <option value="">Select an option</option>
                                                <?php 
                                                $options = explode(',', $field['field_options']);
                                                foreach ($options as $option): ?>
                                                    <option value="<?= trim($option) ?>"><?= trim($option) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        <?php elseif ($field['field_type'] === 'date'): ?>
                                            <input type="date" name="<?= $field['field_name'] ?>" class="form-control" <?= $field['is_required'] ? 'required' : '' ?>>
                                        <?php elseif ($field['field_type'] === 'file'): ?>
                                            <input type="file" name="<?= $field['field_name'] ?>" class="form-control" accept="image/*,.pdf" <?= $field['is_required'] ? 'required' : '' ?>>
                                        <?php elseif ($field['field_type'] === 'checkbox'): ?>
                                            <div class="form-check">
                                                <input type="checkbox" name="<?= $field['field_name'] ?>" class="form-check-input">
                                                <label class="form-check-label"><?= htmlspecialchars($field['field_label']) ?></label>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane"></i> Submit Application
                                </button>
                                <a href="<?= APP_URL ?>" class="btn btn-secondary btn-lg">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
