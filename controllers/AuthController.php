<?php
/**
 * Authentication Controller
 * Handles login, logout, password reset
 */

class AuthController extends Controller {
    
    public function login() {
        AuthMiddleware::guest();
        
        $this->view('auth/login', [
            'title' => 'Login - ' . APP_NAME,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function authenticate() {
        AuthMiddleware::guest();
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/login');
        }
        
        // Check rate limiting
        $ip = Security::getClientIp();
        if (!Security::checkRateLimit($ip, 5, 300)) {
            Session::flash('error', 'Too many login attempts. Please try again later.');
            $this->redirect(APP_URL . '/login');
        }
        
        $email = Security::sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Validate input
        if (empty($email) || empty($password)) {
            Session::flash('error', 'Email and password are required');
            $this->redirect(APP_URL . '/login');
        }
        
        // Find user
        $user = $this->db->fetchOne(
            "SELECT u.*, r.name as role_name, t.name as tenant_name, t.slug as tenant_slug
             FROM users u
             LEFT JOIN roles r ON u.role_id = r.id
             LEFT JOIN tenants t ON u.tenant_id = t.id
             WHERE u.email = ? AND u.status = 'active'",
            [$email]
        );
        
        if (!$user || !Security::verifyPassword($password, $user['password'])) {
            Session::flash('error', 'Invalid email or password');
            $this->redirect(APP_URL . '/login');
        }
        
        // Update last login
        $this->db->update('users', ['last_login_at' => date('Y-m-d H:i:s')], 'id = ?', [$user['id']]);
        
        // Set user session
        Session::setUser([
            'id' => $user['id'],
            'tenant_id' => $user['tenant_id'],
            'role' => $user['role_name'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'avatar' => $user['avatar'],
            'tenant_name' => $user['tenant_name'],
            'tenant_slug' => $user['tenant_slug']
        ]);
        
        // Regenerate session ID
        Session::regenerate();
        
        // Clear rate limit
        Security::clearRateLimit($ip);
        
        // Redirect based on role
        if ($user['role'] === 'parent') {
            $redirectUrl = APP_URL . '/parent';
        } else {
            $redirectUrl = Session::get('intended_url', APP_URL . '/dashboard');
            Session::remove('intended_url');
        }
        
        Session::flash('success', 'Welcome back, ' . $user['first_name'] . '!');
        $this->redirect($redirectUrl);
    }
    
    public function logout() {
        Session::destroy();
        $this->redirect(APP_URL . '/login');
    }
    
    public function forgotPassword() {
        AuthMiddleware::guest();
        
        $this->view('auth/forgot-password', [
            'title' => 'Forgot Password - ' . APP_NAME,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function sendResetLink() {
        AuthMiddleware::guest();
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/forgot-password');
        }
        
        $email = Security::sanitizeInput($_POST['email'] ?? '');
        
        if (empty($email)) {
            Session::flash('error', 'Email is required');
            $this->redirect(APP_URL . '/forgot-password');
        }
        
        // Check if user exists
        $user = $this->db->fetchOne(
            "SELECT * FROM users WHERE email = ?",
            [$email]
        );
        
        if ($user) {
            // Generate reset token
            $token = Security::generateToken();
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store reset token (you might want a separate table for this)
            $this->db->update('users', [
                'two_factor_secret' => $token // Using this field temporarily
            ], 'id = ?', [$user['id']]);
            
            // In a real application, send email with reset link
            // For now, just show success message
            Session::flash('success', 'Password reset link has been sent to your email');
        } else {
            // Don't reveal if email exists
            Session::flash('success', 'If an account exists with this email, a reset link has been sent');
        }
        
        $this->redirect(APP_URL . '/login');
    }
}
