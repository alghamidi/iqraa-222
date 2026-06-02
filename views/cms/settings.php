<?php ob_start(); ?>
<div class="row">
    <div class="col-md-10 offset-md-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Homepage & School Settings</h4>
            <a href="<?= APP_URL ?>/dashboard" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
        
        <?php if (Session::hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= Session::getFlash('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="stat-card mb-4">
            <h5 class="mb-4">School Information</h5>
            <form method="POST" action="<?= APP_URL ?>/cms/settings" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">School Name *</label>
                        <input type="text" name="school_name" class="form-control" required value="<?= htmlspecialchars($tenant['name']) ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">School Logo</label>
                        <input type="file" name="logo" class="form-control" accept="image/*">
                        <?php if ($tenant['logo']): ?>
                            <div class="mt-2">
                                <img src="<?= $tenant['logo'] ?>" alt="Current Logo" style="max-height: 50px;">
                                <small class="text-muted">Current logo</small>
                            </div>
                        <?php endif; ?>
                        <small class="text-muted">Upload your school logo (PNG, JPG, GIF)</small>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Primary Color</label>
                        <input type="color" name="primary_color" class="form-control form-control-color" value="<?= htmlspecialchars($tenant['primary_color'] ?? '#4F46E5') ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Secondary Color</label>
                        <input type="color" name="secondary_color" class="form-control form-control-color" value="<?= htmlspecialchars($tenant['secondary_color'] ?? '#10B981') ?>">
                    </div>
                </div>
                
                <h5 class="mb-3 mt-4">Contact Information</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contact Email *</label>
                        <input type="email" name="contact_email" class="form-control" required value="<?= htmlspecialchars($tenant['email']) ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contact Phone</label>
                        <input type="text" name="contact_phone" class="form-control" value="<?= htmlspecialchars($tenant['phone']) ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Contact Address</label>
                    <textarea name="contact_address" class="form-control" rows="2"><?= htmlspecialchars($tenant['address']) ?></textarea>
                </div>
                
                <h5 class="mb-3 mt-4">Homepage Hero Section</h5>
                <div class="mb-3">
                    <label class="form-label">Hero Title</label>
                    <input type="text" name="hero_title" class="form-control" value="<?= htmlspecialchars($settings['hero_title'] ?? '') ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Hero Subtitle</label>
                    <textarea name="hero_subtitle" class="form-control" rows="2"><?= htmlspecialchars($settings['hero_subtitle'] ?? '') ?></textarea>
                </div>
                
                <h5 class="mb-3 mt-4">About Section</h5>
                <div class="mb-3">
                    <label class="form-label">About Title</label>
                    <input type="text" name="about_title" class="form-control" value="<?= htmlspecialchars($settings['about_title'] ?? '') ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">About Content</label>
                    <textarea name="about_content" class="form-control" rows="4"><?= htmlspecialchars($settings['about_content'] ?? '') ?></textarea>
                </div>
                
                <h5 class="mb-3 mt-4">Homepage Headings</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Features Section Heading</label>
                        <input type="text" name="features_heading" class="form-control" value="<?= htmlspecialchars($settings['features_heading'] ?? 'What We Offer') ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Teachers Section Heading</label>
                        <input type="text" name="teachers_heading" class="form-control" value="<?= htmlspecialchars($settings['teachers_heading'] ?? 'Our Teachers') ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Courses Section Heading</label>
                        <input type="text" name="courses_heading" class="form-control" value="<?= htmlspecialchars($settings['courses_heading'] ?? 'Our Courses') ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pricing Section Heading</label>
                        <input type="text" name="pricing_heading" class="form-control" value="<?= htmlspecialchars($settings['pricing_heading'] ?? 'Our Pricing') ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Testimonials Section Heading</label>
                        <input type="text" name="testimonials_heading" class="form-control" value="<?= htmlspecialchars($settings['testimonials_heading'] ?? 'What Parents Say') ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contact Section Heading</label>
                        <input type="text" name="contact_heading" class="form-control" value="<?= htmlspecialchars($settings['contact_heading'] ?? 'Get In Touch') ?>">
                    </div>
                </div>
                
                <h5 class="mb-3 mt-4">Homepage Images</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Welcome Section Image</label>
                        <input type="file" name="welcome_image" class="form-control" accept="image/*">
                        <?php if ($settings['welcome_image']): ?>
                            <div class="mt-2">
                                <img src="<?= $settings['welcome_image'] ?>" alt="Welcome Image" style="max-height: 100px;">
                                <small class="text-muted">Current image</small>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Arts Course Image</label>
                        <input type="file" name="arts_image" class="form-control" accept="image/*">
                        <?php if ($settings['arts_image']): ?>
                            <div class="mt-2">
                                <img src="<?= $settings['arts_image'] ?>" alt="Arts Image" style="max-height: 100px;">
                                <small class="text-muted">Current image</small>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Language Course Image</label>
                        <input type="file" name="language_image" class="form-control" accept="image/*">
                        <?php if ($settings['language_image']): ?>
                            <div class="mt-2">
                                <img src="<?= $settings['language_image'] ?>" alt="Language Image" style="max-height: 100px;">
                                <small class="text-muted">Current image</small>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Music Course Image</label>
                        <input type="file" name="music_image" class="form-control" accept="image/*">
                        <?php if ($settings['music_image']): ?>
                            <div class="mt-2">
                                <img src="<?= $settings['music_image'] ?>" alt="Music Image" style="max-height: 100px;">
                                <small class="text-muted">Current image</small>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sports Course Image</label>
                        <input type="file" name="sports_image" class="form-control" accept="image/*">
                        <?php if ($settings['sports_image']): ?>
                            <div class="mt-2">
                                <img src="<?= $settings['sports_image'] ?>" alt="Sports Image" style="max-height: 100px;">
                                <small class="text-muted">Current image</small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <h5 class="mb-3 mt-4">Admission Control</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Admission Status</label>
                        <select name="admission_status" class="form-select">
                            <option value="open" <?= ($settings['admission_status'] ?? '') === 'open' ? 'selected' : '' ?>>Open</option>
                            <option value="closed" <?= ($settings['admission_status'] ?? '') === 'closed' ? 'selected' : '' ?>>Closed</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Admission Period</label>
                        <input type="text" name="admission_period" class="form-control" value="<?= htmlspecialchars($settings['admission_period'] ?? '') ?>" placeholder="e.g., 2024/2025 Academic Year">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Admission Announcement Message</label>
                    <textarea name="admission_message" class="form-control" rows="3"><?= htmlspecialchars($settings['admission_message'] ?? '') ?></textarea>
                    <small class="text-muted">This message will be displayed on the admission page</small>
                </div>
                
                <h5 class="mb-3 mt-4">Application Settings</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Collect Text Data</label>
                        <div class="form-check">
                            <input type="checkbox" name="collect_text" class="form-check-input" id="collect_text" <?= ($settings['collect_text'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="collect_text">Enable text fields</label>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Collect Images</label>
                        <div class="form-check">
                            <input type="checkbox" name="collect_images" class="form-check-input" id="collect_images" <?= ($settings['collect_images'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="collect_images">Enable image uploads</label>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Collect Contact Info</label>
                        <div class="form-check">
                            <input type="checkbox" name="collect_contact" class="form-check-input" id="collect_contact" <?= ($settings['collect_contact'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="collect_contact">Enable email/phone fields</label>
                        </div>
                    </div>
                </div>
                
                <h5 class="mb-3 mt-4">System Settings</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">System Name (School ERP)</label>
                        <input type="text" name="system_name" class="form-control" value="<?= htmlspecialchars($settings['system_name'] ?? 'School ERP') ?>">
                        <small class="text-muted">This will be displayed in the admin dashboard</small>
                    </div>
                </div>
                
                <h5 class="mb-3 mt-4">Social Media</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Facebook</label>
                        <input type="text" name="social_facebook" class="form-control" value="<?= htmlspecialchars($settings['social_facebook'] ?? '') ?>">
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Twitter</label>
                        <input type="text" name="social_twitter" class="form-control" value="<?= htmlspecialchars($settings['social_twitter'] ?? '') ?>">
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Instagram</label>
                        <input type="text" name="social_instagram" class="form-control" value="<?= htmlspecialchars($settings['social_instagram'] ?? '') ?>">
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label">LinkedIn</label>
                        <input type="text" name="social_linkedin" class="form-control" value="<?= htmlspecialchars($settings['social_linkedin'] ?? '') ?>">
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/app.php'; ?>
