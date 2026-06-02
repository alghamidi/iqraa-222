<?php
/**
 * Registration Token Controller
 * Manages registration tokens for admission applications
 */

class RegistrationTokenController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $tokens = $this->db->fetchAll(
            "SELECT rt.*, CONCAT(u.first_name, ' ', u.last_name) as parent_name
             FROM registration_tokens rt
             LEFT JOIN parents p ON rt.parent_id = p.id
             LEFT JOIN users u ON p.user_id = u.id
             WHERE rt.tenant_id = ?
             ORDER BY rt.created_at DESC",
            [$tenant_id]
        );
        
        $this->view('registration-tokens/index', [
            'title' => 'Registration Tokens - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'tokens' => $tokens,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function create() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $this->view('registration-tokens/create', [
            'title' => 'Generate Tokens - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function store() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/registration-tokens/create');
        }
        
        $tenant_id = Session::getTenantId();
        $count = intval($_POST['count'] ?? 1);
        $price = floatval($_POST['price'] ?? 0);
        
        $generated = 0;
        for ($i = 0; $i < $count; $i++) {
            $token = $this->generateToken();
            
            try {
                $this->db->insert('registration_tokens', [
                    'tenant_id' => $tenant_id,
                    'token' => $token,
                    'price' => $price,
                    'status' => 'available',
                    'expires_at' => date('Y-m-d H:i:s', strtotime('+30 days'))
                ]);
                $generated++;
            } catch (Exception $e) {
                // Skip duplicate tokens
            }
        }
        
        Session::flash('success', "Generated $generated registration tokens successfully");
        $this->redirect(APP_URL . '/registration-tokens');
    }
    
    public function purchase() {
        AuthMiddleware::handle();
        
        $user_id = Session::getUserId();
        $tenant_id = Session::getTenantId();
        
        // Get parent record
        $parent = $this->db->fetchOne(
            "SELECT id FROM parents WHERE user_id = ? AND tenant_id = ?",
            [$user_id, $tenant_id]
        );
        
        if (!$parent) {
            Session::flash('error', 'Parent record not found');
            $this->redirect(APP_URL . '/parent');
        }
        
        // Get available token
        $token = $this->db->fetchOne(
            "SELECT * FROM registration_tokens 
             WHERE tenant_id = ? AND status = 'available' 
             ORDER BY created_at ASC LIMIT 1",
            [$tenant_id]
        );
        
        if (!$token) {
            Session::flash('error', 'No registration tokens available. Please contact administration.');
            $this->redirect(APP_URL . '/parent');
        }
        
        // Update token status to purchased
        $this->db->update('registration_tokens', [
            'parent_id' => $parent['id'],
            'status' => 'purchased',
            'purchased_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$token['id']]);
        
        Session::flash('success', 'Registration token purchased successfully. Token: ' . $token['token']);
        $this->redirect(APP_URL . '/parent');
    }
    
    private function generateToken() {
        // Generate 7 random numbers
        $numbers = '';
        for ($i = 0; $i < 7; $i++) {
            $numbers .= rand(0, 9);
        }
        
        // Generate 3 random letters
        $letters = '';
        for ($i = 0; $i < 3; $i++) {
            $letters .= chr(rand(65, 90)); // A-Z
        }
        
        return $numbers . $letters;
    }
}
