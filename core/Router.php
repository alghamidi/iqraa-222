<?php
/**
 * Router Class
 * Handles URL routing and dispatching
 */

class Router {
    private $routes = [];
    
    public function __construct() {
        $this->loadRoutes();
    }
    
    /**
     * Load all routes
     */
    private function loadRoutes() {
        // Public routes
        $this->addRoute('GET', '', 'HomeController@index');
        $this->addRoute('GET', 'home', 'HomeController@index');
        $this->addRoute('GET', 'about', 'HomeController@about');
        $this->addRoute('GET', 'contact', 'HomeController@contact');
        $this->addRoute('POST', 'contact', 'HomeController@submitContact');
        $this->addRoute('GET', 'login', 'AuthController@login');
        $this->addRoute('POST', 'login', 'AuthController@authenticate');
        $this->addRoute('GET', 'logout', 'AuthController@logout');
        $this->addRoute('GET', 'forgot-password', 'AuthController@forgotPassword');
        $this->addRoute('POST', 'forgot-password', 'AuthController@sendResetLink');
        
        // Registration
        $this->addRoute('GET', 'register', 'RegistrationController@index');
        $this->addRoute('POST', 'register', 'RegistrationController@register');
        
        // Dashboard routes (require authentication)
        $this->addRoute('GET', 'dashboard', 'DashboardController@index');
        $this->addRoute('GET', 'dashboard/overview', 'DashboardController@overview');
        
        // Tenant management (super admin only)
        $this->addRoute('GET', 'tenants', 'TenantController@index');
        $this->addRoute('GET', 'tenants/create', 'TenantController@create');
        $this->addRoute('POST', 'tenants', 'TenantController@store');
        $this->addRoute('GET', 'tenants/edit/[id]', 'TenantController@edit');
        $this->addRoute('POST', 'tenants/update/[id]', 'TenantController@update');
        $this->addRoute('POST', 'tenants/delete/[id]', 'TenantController@delete');
        
        // User management
        $this->addRoute('GET', 'users', 'UserController@index');
        $this->addRoute('GET', 'users/create', 'UserController@create');
        $this->addRoute('POST', 'users', 'UserController@store');
        $this->addRoute('GET', 'users/edit/[id]', 'UserController@edit');
        $this->addRoute('POST', 'users/update/[id]', 'UserController@update');
        $this->addRoute('POST', 'users/delete/[id]', 'UserController@delete');
        
        // Student management
        $this->addRoute('GET', 'students', 'StudentController@index');
        $this->addRoute('GET', 'students/create', 'StudentController@create');
        $this->addRoute('POST', 'students', 'StudentController@store');
        $this->addRoute('GET', 'students/edit/[id]', 'StudentController@edit');
        $this->addRoute('POST', 'students/update/[id]', 'StudentController@update');
        $this->addRoute('GET', 'students/show/[id]', 'StudentController@show');
        $this->addRoute('POST', 'students/delete/[id]', 'StudentController@delete');
        
        // Teacher management
        $this->addRoute('GET', 'teachers', 'TeacherController@index');
        $this->addRoute('GET', 'teachers/create', 'TeacherController@create');
        $this->addRoute('POST', 'teachers', 'TeacherController@store');
        $this->addRoute('GET', 'teachers/edit/[id]', 'TeacherController@edit');
        $this->addRoute('POST', 'teachers/update/[id]', 'TeacherController@update');
        $this->addRoute('GET', 'teachers/show/[id]', 'TeacherController@show');
        $this->addRoute('POST', 'teachers/delete/[id]', 'TeacherController@delete');
        
        // Academic structure
        $this->addRoute('GET', 'faculties', 'FacultyController@index');
        $this->addRoute('GET', 'faculties/create', 'FacultyController@create');
        $this->addRoute('POST', 'faculties', 'FacultyController@store');
        $this->addRoute('GET', 'departments', 'DepartmentController@index');
        $this->addRoute('GET', 'programs', 'ProgramController@index');
        $this->addRoute('GET', 'classes', 'ClassController@index');
        $this->addRoute('GET', 'subjects', 'SubjectController@index');
        
        // Attendance
        $this->addRoute('GET', 'attendance', 'AttendanceController@index');
        $this->addRoute('GET', 'attendance/mark', 'AttendanceController@mark');
        $this->addRoute('POST', 'attendance', 'AttendanceController@store');
        
        // Exams
        $this->addRoute('GET', 'exams', 'ExamController@index');
        $this->addRoute('GET', 'exams/create', 'ExamController@create');
        $this->addRoute('POST', 'exams', 'ExamController@store');
        $this->addRoute('GET', 'exams/results', 'ResultController@index');
        $this->addRoute('POST', 'exams/results', 'ResultController@store');
        
        // Fees
        $this->addRoute('GET', 'fees', 'FeeController@index');
        $this->addRoute('GET', 'fees/structures', 'FeeController@structures');
        $this->addRoute('POST', 'fees/structures', 'FeeController@storeStructure');
        $this->addRoute('GET', 'fees/payments', 'PaymentController@index');
        $this->addRoute('POST', 'fees/payments', 'PaymentController@store');
        
        // Reports
        $this->addRoute('GET', 'reports', 'ReportController@index');
        $this->addRoute('GET', 'reports/students', 'ReportController@students');
        $this->addRoute('GET', 'reports/attendance', 'ReportController@attendance');
        $this->addRoute('GET', 'reports/exams', 'ReportController@exams');
        $this->addRoute('GET', 'reports/fees', 'ReportController@fees');
        
        // CMS
        $this->addRoute('GET', 'cms', 'CmsController@index');
        $this->addRoute('GET', 'cms/settings', 'CmsController@settings');
        $this->addRoute('POST', 'cms/settings', 'CmsController@updateSettings');
        $this->addRoute('GET', 'cms/sliders', 'CmsController@sliders');
        $this->addRoute('POST', 'cms/sliders', 'CmsController@storeSlider');
        $this->addRoute('POST', 'cms/sliders/delete/[id]', 'CmsController@deleteSlider');
        $this->addRoute('GET', 'cms/testimonials', 'CmsController@testimonials');
        $this->addRoute('POST', 'cms/testimonials', 'CmsController@storeTestimonial');
        $this->addRoute('POST', 'cms/testimonials/delete/[id]', 'CmsController@deleteTestimonial');
        
        // Parent
        $this->addRoute('GET', 'parent', 'ParentController@index');
        $this->addRoute('GET', 'parent/child/[id]', 'ParentController@child');
        
        // Users
        $this->addRoute('GET', 'users', 'UserController@index');
        $this->addRoute('GET', 'users/create', 'UserController@create');
        $this->addRoute('POST', 'users', 'UserController@store');
        $this->addRoute('GET', 'users/edit/[id]', 'UserController@edit');
        $this->addRoute('POST', 'users/update/[id]', 'UserController@update');
        $this->addRoute('POST', 'users/delete/[id]', 'UserController@delete');
        
        // Roles
        $this->addRoute('GET', 'roles', 'RoleController@index');
        $this->addRoute('GET', 'roles/create', 'RoleController@create');
        $this->addRoute('POST', 'roles', 'RoleController@store');
        $this->addRoute('GET', 'roles/edit/[id]', 'RoleController@edit');
        $this->addRoute('POST', 'roles/update/[id]', 'RoleController@update');
        $this->addRoute('POST', 'roles/delete/[id]', 'RoleController@delete');
        
        // Admission
        $this->addRoute('GET', 'admission', 'AdmissionController@index');
        $this->addRoute('POST', 'admission', 'AdmissionController@submit');
        $this->addRoute('GET', 'admission/status', 'AdmissionController@status');
        
        // Registration Tokens
        $this->addRoute('GET', 'registration-tokens', 'RegistrationTokenController@index');
        $this->addRoute('GET', 'registration-tokens/create', 'RegistrationTokenController@create');
        $this->addRoute('POST', 'registration-tokens', 'RegistrationTokenController@store');
        $this->addRoute('POST', 'registration-tokens/purchase', 'RegistrationTokenController@purchase');
        
        // Report Sheets
        $this->addRoute('GET', 'report-sheets', 'ReportSheetController@index');
        $this->addRoute('GET', 'report-sheets/generate', 'ReportSheetController@generate');
        $this->addRoute('POST', 'report-sheets/generate', 'ReportSheetController@store');
        $this->addRoute('GET', 'report-sheets/view/[id]', 'ReportSheetController@view');
        
        // Bulk Results
        $this->addRoute('GET', 'bulk-results', 'BulkResultController@index');
        $this->addRoute('POST', 'bulk-results/import', 'BulkResultController@import');
        
        // Payment Types
        $this->addRoute('GET', 'payment-types', 'PaymentTypeController@index');
        $this->addRoute('GET', 'payment-types/create', 'PaymentTypeController@create');
        $this->addRoute('POST', 'payment-types', 'PaymentTypeController@store');
        $this->addRoute('GET', 'payment-types/edit/[id]', 'PaymentTypeController@edit');
        $this->addRoute('POST', 'payment-types/update/[id]', 'PaymentTypeController@update');
        $this->addRoute('POST', 'payment-types/delete/[id]', 'PaymentTypeController@delete');
        
        // Application Forms
        $this->addRoute('GET', 'application-forms/fields', 'ApplicationFormController@fields');
        $this->addRoute('POST', 'application-forms/fields', 'ApplicationFormController@storeField');
        $this->addRoute('POST', 'application-forms/fields/delete/[id]', 'ApplicationFormController@deleteField');
        $this->addRoute('GET', 'application-forms/applications', 'ApplicationFormController@applications');
        $this->addRoute('GET', 'application-forms/review/[id]', 'ApplicationFormController@reviewApplication');
        $this->addRoute('POST', 'application-forms/update/[id]', 'ApplicationFormController@updateApplicationStatus');
        
        // Payment Gateway
        $this->addRoute('GET', 'payment-gateway/settings', 'PaymentGatewayController@settings');
        $this->addRoute('POST', 'payment-gateway/settings', 'PaymentGatewayController@updateSettings');
        $this->addRoute('GET', 'payment-gateway/transactions', 'PaymentGatewayController@transactions');
        $this->addRoute('POST', 'payment-gateway/initialize', 'PaymentGatewayController@initializePayment');
        $this->addRoute('GET', 'payment-gateway/callback/[reference]', 'PaymentGatewayController@verifyPayment');
        
        // API routes
        $this->addRoute('GET', 'api/tenants', 'Api\TenantController@index');
        $this->addRoute('GET', 'api/students', 'Api\StudentController@index');
        $this->addRoute('GET', 'api/teachers', 'Api\TeacherController@index');
    }
    
    /**
     * Add a route
     */
    private function addRoute($method, $path, $handler) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler
        ];
    }
    
    /**
     * Dispatch the request to the appropriate controller
     */
    public function dispatch($path) {
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Find matching route
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $this->matchPath($route['path'], $path, $params)) {
                $this->callHandler($route['handler'], $params);
                return;
            }
        }
        
        // No route found - 404
        $this->notFound();
    }
    
    /**
     * Match path pattern
     */
    private function matchPath($pattern, $path, &$params = []) {
        $params = [];
        
        // Convert pattern to regex
        $regex = preg_replace('/\[([a-zA-Z_]+)\]/', '([^/]+)', $pattern);
        $regex = str_replace('/', '\/', $regex);
        $regex = '/^' . $regex . '$/';
        
        if (preg_match($regex, $path, $matches)) {
            // Extract named parameters
            preg_match_all('/\[([a-zA-Z_]+)\]/', $pattern, $paramNames);
            foreach ($paramNames[1] as $index => $name) {
                $params[$name] = $matches[$index + 1];
            }
            return true;
        }
        
        return false;
    }
    
    /**
     * Call the handler
     */
    private function callHandler($handler, $params = []) {
        list($controllerName, $methodName) = explode('@', $handler);
        
        // Handle API controllers
        if (strpos($controllerName, 'Api\\') === 0) {
            $controllerName = str_replace('Api\\', '', $controllerName);
            $controllerFile = __DIR__ . '/../controllers/api/' . $controllerName . '.php';
        } else {
            $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';
        }
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controller = new $controllerName();
            
            if (method_exists($controller, $methodName)) {
                call_user_func_array([$controller, $methodName], $params);
            } else {
                $this->error("Method {$methodName} not found in {$controllerName}");
            }
        } else {
            $this->error("Controller {$controllerName} not found");
        }
    }
    
    /**
     * 404 Not Found
     */
    private function notFound() {
        http_response_code(404);
        require_once __DIR__ . '/../views/errors/404.php';
    }
    
    /**
     * Error response
     */
    private function error($message) {
        http_response_code(500);
        if (APP_ENV === 'development') {
            echo $message;
        } else {
            echo "Internal Server Error";
        }
    }
}
