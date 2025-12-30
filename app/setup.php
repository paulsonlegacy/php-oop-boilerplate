<?php

use App\Core\Database;

function create_tables() {
    // Your DB model tables here
    // Use: CREATE TABLE IF NOT EXISTS (no need in_array check)
    
    $query = "CREATE TABLE IF NOT EXISTS users (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        display_name VARCHAR(100) NOT NULL,
        profile_picture VARCHAR(255) DEFAULT NULL,
        bio TEXT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        email_verified TINYINT(1) DEFAULT 0,
        is_blocked TINYINT DEFAULT 0,
        is_staff TINYINT DEFAULT 0,
        is_superuser TINYINT DEFAULT 0, 
        reset_token_hash VARCHAR(255) UNIQUE NULL, 
        reset_token_expires DATETIME NULL
    )";
    Database::execute($query);
    
    // $query = "CREATE TABLE IF NOT EXISTS settings (...)";
    // Database::execute($query);
}