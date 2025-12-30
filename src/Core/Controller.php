<?php
namespace App\Core;

class Controller {
    
    /**
     * Render a view file
     */
    /**
     * Render a view with optional layout
     */
    protected function view($viewName, $data = [], $layout = true) {
        // Extract data to variables
        extract($data);
        
        // Build view file path
        $viewFile = VIEW_PATH . str_replace('.', '/', $viewName) . '.php';
        
        if (!file_exists($viewFile)) {
            die("View not found: {$viewName}");
        }
        
        // If layout needed
        if ($layout) {
            // Determine which layout to use
            if (strpos($viewName, 'landing/') === 0) {
                // Landing pages use landing layout
                require VIEW_PATH . 'landing/layout.php';
            } elseif (strpos($viewName, 'dashboard/') === 0) {
                // Dashboard pages use dashboard layout
                require VIEW_PATH . 'dashboard/layout.php';
            } elseif (strpos($viewName, 'admin/') === 0) {
                // Admin pages use admin layout
                require VIEW_PATH . 'admin/layout.php';
            } else {
                // No layout, load view directly
                require $viewFile;
            }
        } else {
            // No layout, load view directly (for auth, errors, etc)
            require $viewFile;
        }
    }
    
    /**
     * Redirect to another page
     */
    protected function redirect($path, $message = null, $type = 'info') {
        if ($message) {
            $_SESSION['flash_message'] = $message;
            $_SESSION['flash_type'] = $type;
        }
        
        header("Location: " . BASE_URL . "/" . ltrim($path, '/'));
        exit;
    }
    
    /**
     * Return JSON response
     */
    protected function json(mixed $data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Check if user is authenticated
     */
    protected function requireAuth() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login', 'Please login to continue', 'warning');
        }
    }
    
    /**
     * Check if user is admin
     */
    protected function requireAdmin() {
        $this->requireAuth();
        
        if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
            $this->redirect('account/dashboard', 'Access denied', 'danger');
        }
    }
    
    /**
     * Get POST data
     */
    protected function input($key, $default = null) {
        return $_POST[$key] ?? $default;
    }
}