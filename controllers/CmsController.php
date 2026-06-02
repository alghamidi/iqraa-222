<?php
/**
 * CMS Controller
 * Manages homepage content and settings
 */

class CmsController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        // Get homepage settings
        $settings = $this->db->fetchOne(
            "SELECT * FROM homepage_settings WHERE tenant_id = ?",
            [$tenant_id]
        );
        
        // Get sliders
        $sliders = $this->db->fetchAll(
            "SELECT * FROM cms_sliders WHERE tenant_id = ? ORDER BY order_index ASC",
            [$tenant_id]
        );
        
        // Get testimonials
        $testimonials = $this->db->fetchAll(
            "SELECT * FROM cms_testimonials WHERE tenant_id = ? ORDER BY created_at DESC",
            [$tenant_id]
        );
        
        // Get pages
        $pages = $this->db->fetchAll(
            "SELECT * FROM cms_pages WHERE tenant_id = ? ORDER BY created_at DESC",
            [$tenant_id]
        );
        
        $this->view('cms/index', [
            'title' => 'CMS - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'settings' => $settings,
            'sliders' => $sliders,
            'testimonials' => $testimonials,
            'pages' => $pages,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function settings() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $settings = $this->db->fetchOne(
            "SELECT * FROM homepage_settings WHERE tenant_id = ?",
            [$tenant_id]
        );
        
        $tenant = $this->db->fetchOne(
            "SELECT * FROM tenants WHERE id = ?",
            [$tenant_id]
        );
        
        $this->view('cms/settings', [
            'title' => 'Homepage Settings - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'settings' => $settings,
            'tenant' => $tenant,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function updateSettings() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/cms/settings');
        }
        
        $tenant_id = Session::getTenantId();
        
        // Handle logo file upload
        $logo_path = '';
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = APP_ROOT . '/uploads/logos/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_extension = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array(strtolower($file_extension), $allowed_extensions)) {
                $file_name = 'logo_' . $tenant_id . '_' . time() . '.' . $file_extension;
                $upload_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['logo']['tmp_name'], $upload_path)) {
                    $logo_path = APP_URL . '/uploads/logos/' . $file_name;
                }
            }
        }
        
        // Update tenant info (logo, name, colors)
        $tenant_data = [
            'name' => Security::sanitizeInput($_POST['school_name']),
            'primary_color' => Security::sanitizeInput($_POST['primary_color'] ?? '#4F46E5'),
            'secondary_color' => Security::sanitizeInput($_POST['secondary_color'] ?? '#10B981'),
            'email' => Security::sanitizeInput($_POST['contact_email']),
            'phone' => Security::sanitizeInput($_POST['contact_phone']),
            'address' => Security::sanitizeInput($_POST['contact_address'])
        ];
        
        // Only update logo if a new file was uploaded
        if ($logo_path) {
            $tenant_data['logo'] = $logo_path;
        }
        
        $this->db->update('tenants', $tenant_data, 'id = ?', [$tenant_id]);
        
        // Handle homepage image uploads
        $image_fields = ['welcome_image', 'arts_image', 'language_image', 'music_image', 'sports_image'];
        $settings_data = [];
        
        foreach ($image_fields as $field) {
            if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES[$field];
                
                // Validate file
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!in_array($file['type'], $allowed_types)) {
                    Session::flash('error', 'Invalid file type for ' . $field);
                    $this->redirect(APP_URL . '/cms/settings');
                }
                
                if ($file['size'] > 5 * 1024 * 1024) {
                    Session::flash('error', 'File too large for ' . $field);
                    $this->redirect(APP_URL . '/cms/settings');
                }
                
                // Create upload directory if it doesn't exist
                $upload_dir = dirname(__DIR__) . '/uploads/homepage/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                // Generate unique filename
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = $field . '_' . time() . '_' . uniqid() . '.' . $extension;
                $filepath = $upload_dir . $filename;
                
                // Move uploaded file
                if (move_uploaded_file($file['tmp_name'], $filepath)) {
                    // Store the URL path
                    $settings_data[$field] = APP_URL . '/uploads/homepage/' . $filename;
                }
            }
        }
        
        // Update settings in database
        if (!empty($settings_data)) {
            foreach ($settings_data as $key => $value) {
                $existing = $this->db->fetchOne(
                    "SELECT id FROM cms_settings WHERE tenant_id = ? AND setting_key = ?",
                    [$tenant_id, $key]
                );
                
                if ($existing) {
                    $this->db->update('cms_settings', ['setting_value' => $value], 'id = ?', [$existing['id']]);
                } else {
                    $this->db->insert('cms_settings', [
                        'tenant_id' => $tenant_id,
                        'setting_key' => $key,
                        'setting_value' => $value
                    ]);
                }
            }
        }
        
        // Update homepage settings
        $settings_data = [
            'hero_title' => Security::sanitizeInput($_POST['hero_title'] ?? ''),
            'hero_subtitle' => Security::sanitizeInput($_POST['hero_subtitle'] ?? ''),
            'about_title' => Security::sanitizeInput($_POST['about_title'] ?? ''),
            'about_content' => Security::sanitizeInput($_POST['about_content'] ?? ''),
            'features_heading' => Security::sanitizeInput($_POST['features_heading'] ?? 'What We Offer'),
            'teachers_heading' => Security::sanitizeInput($_POST['teachers_heading'] ?? 'Our Teachers'),
            'courses_heading' => Security::sanitizeInput($_POST['courses_heading'] ?? 'Our Courses'),
            'pricing_heading' => Security::sanitizeInput($_POST['pricing_heading'] ?? 'Our Pricing'),
            'testimonials_heading' => Security::sanitizeInput($_POST['testimonials_heading'] ?? 'What Parents Say'),
            'contact_heading' => Security::sanitizeInput($_POST['contact_heading'] ?? 'Get In Touch'),
            'contact_email' => Security::sanitizeInput($_POST['contact_email']),
            'contact_phone' => Security::sanitizeInput($_POST['contact_phone']),
            'contact_address' => Security::sanitizeInput($_POST['contact_address']),
            'social_facebook' => Security::sanitizeInput($_POST['social_facebook'] ?? ''),
            'social_twitter' => Security::sanitizeInput($_POST['social_twitter'] ?? ''),
            'social_instagram' => Security::sanitizeInput($_POST['social_instagram'] ?? ''),
            'social_linkedin' => Security::sanitizeInput($_POST['social_linkedin'] ?? ''),
            'admission_status' => Security::sanitizeInput($_POST['admission_status'] ?? 'closed'),
            'admission_period' => Security::sanitizeInput($_POST['admission_period'] ?? ''),
            'admission_message' => Security::sanitizeInput($_POST['admission_message'] ?? ''),
            'collect_text' => isset($_POST['collect_text']) ? '1' : '0',
            'collect_images' => isset($_POST['collect_images']) ? '1' : '0',
            'collect_contact' => isset($_POST['collect_contact']) ? '1' : '0',
            'system_name' => Security::sanitizeInput($_POST['system_name'] ?? 'School ERP')
        ];
        
        $existing = $this->db->fetchOne(
            "SELECT id FROM homepage_settings WHERE tenant_id = ?",
            [$tenant_id]
        );
        
        if ($existing) {
            $this->db->update('homepage_settings', $settings_data, 'id = ?', [$existing['id']]);
        } else {
            $settings_data['tenant_id'] = $tenant_id;
            $this->db->insert('homepage_settings', $settings_data);
        }
        
        Session::flash('success', 'Settings updated successfully');
        $this->redirect(APP_URL . '/cms/settings');
    }
    
    public function sliders() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $sliders = $this->db->fetchAll(
            "SELECT * FROM cms_sliders WHERE tenant_id = ? ORDER BY order_index ASC",
            [$tenant_id]
        );
        
        $this->view('cms/sliders', [
            'title' => 'Manage Sliders - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'sliders' => $sliders,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function storeSlider() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/cms/sliders');
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'tenant_id' => $tenant_id,
            'title' => Security::sanitizeInput($_POST['title'] ?? ''),
            'subtitle' => Security::sanitizeInput($_POST['subtitle'] ?? ''),
            'image' => Security::sanitizeInput($_POST['image'] ?? ''),
            'link' => Security::sanitizeInput($_POST['link'] ?? ''),
            'order_index' => Security::sanitizeInput($_POST['order_index'] ?? 0),
            'status' => 'active'
        ];
        
        $this->db->insert('cms_sliders', $data);
        Session::flash('success', 'Slider added successfully');
        $this->redirect(APP_URL . '/cms/sliders');
    }
    
    public function deleteSlider($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/cms/sliders');
        }
        
        $tenant_id = Session::getTenantId();
        $this->db->delete('cms_sliders', 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
        Session::flash('success', 'Slider deleted successfully');
        $this->redirect(APP_URL . '/cms/sliders');
    }
    
    public function testimonials() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $testimonials = $this->db->fetchAll(
            "SELECT * FROM cms_testimonials WHERE tenant_id = ? ORDER BY created_at DESC",
            [$tenant_id]
        );
        
        $this->view('cms/testimonials', [
            'title' => 'Manage Testimonials - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'testimonials' => $testimonials,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function storeTestimonial() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/cms/testimonials');
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'tenant_id' => $tenant_id,
            'name' => Security::sanitizeInput($_POST['name']),
            'designation' => Security::sanitizeInput($_POST['designation'] ?? ''),
            'content' => Security::sanitizeInput($_POST['content']),
            'image' => Security::sanitizeInput($_POST['image'] ?? ''),
            'rating' => Security::sanitizeInput($_POST['rating'] ?? 5),
            'status' => 'active'
        ];
        
        $this->db->insert('cms_testimonials', $data);
        Session::flash('success', 'Testimonial added successfully');
        $this->redirect(APP_URL . '/cms/testimonials');
    }
    
    public function deleteTestimonial($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/cms/testimonials');
        }
        
        $tenant_id = Session::getTenantId();
        $this->db->delete('cms_testimonials', 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
        Session::flash('success', 'Testimonial deleted successfully');
        $this->redirect(APP_URL . '/cms/testimonials');
    }
}
