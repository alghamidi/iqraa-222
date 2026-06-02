<?php
/**
 * Authentication Middleware
 * Checks if user is authenticated
 */

class AuthMiddleware {
    
    public static function handle() {
        if (!Session::isLoggedIn()) {
            // Store intended URL for redirect after login
            Session::set('intended_url', $_SERVER['REQUEST_URI']);
            
            if (Security::isAjax()) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized']);
                exit;
            }
            
            header('Location: ' . APP_URL . '/login');
            exit;
        }
    }
    
    public static function guest() {
        if (Session::isLoggedIn()) {
            header('Location: ' . APP_URL . '/dashboard');
            exit;
        }
    }
}
