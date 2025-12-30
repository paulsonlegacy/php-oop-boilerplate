<?php
/**
 * Application Bootstrap
 * Loads everything needed to run the app
 */

// Load configuration first
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/setup.php';


// Autoloader - Simple class loader
spl_autoload_register(function ($class) {
    // Convert namespace to file path
    // App\Controllers\HomeController -> src/Controllers/HomeController.php
    
    $prefix = 'App\\';
    $base_dir = SRC_PATH;
    
    // Check if class uses our namespace
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return; // Not our class
    }
    
    // Get the relative class name
    $relative_class = substr($class, $len);
    
    // Convert to file path
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // DEBUG: Remove after fixing
    // if ($class === 'App\Core\Controller') {
    //     echo "Looking for Controller at: $file<br>";
    //     echo "File exists: " . (file_exists($file) ? 'YES' : 'NO') . "<br>";
    //     echo "SRC_PATH = $base_dir<br>";
    //     die();
    // }
    
    // Load the file if it exists
    if (file_exists($file)) {
        require_once $file;
    }
});

// Load helper functions
require_once SRC_PATH . 'Helpers/functions.php';

// Create tables (run once)
create_tables();

// Rate limiting
limit_requests();