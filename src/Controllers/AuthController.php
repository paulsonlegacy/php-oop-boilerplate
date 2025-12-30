<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Setting;

class AuthController extends Controller {
    
    private $userModel;
    private $settingModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->settingModel = new Setting();
    }
    
    /**
     * Show login form
     */
    public function showLogin() {
        // Redirect if already logged in
        if (isset($_SESSION['user_id'])) {
            $this->redirect('account/dashboard');
        }
        
        $setting = $this->settingModel->getSiteSettings();
        
        $data = [
            'title' => 'Login | ' . $setting['name'],
            'setting' => $setting,
        ];
        
        $this->view('landing/login', $data);
    }
    
    /**
     * Handle login
     */
    public function login() {
        $email = $this->input('email');
        $password = $this->input('password');
        
        // Validate
        if (empty($email) || empty($password)) {
            $this->redirect('login', 'Please fill all fields', 'danger');
        }
        
        // Verify credentials
        $user = $this->userModel->verifyLogin($email, $password);
        
        if (!$user) {
            $this->redirect('login', 'Invalid email or password', 'danger');
        }
        
        // Check if account is active
        if ($user['status'] !== 'active') {
            $this->redirect('login', 'Your account is not active', 'danger');
        }
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['is_admin'] = ($user['role'] === 'admin') ? 1 : 0;
        
        // Redirect based on role
        if ($_SESSION['is_admin']) {
            $this->redirect('admin/dashboard', 'Welcome back, Admin!', 'success');
        } else {
            $this->redirect('account/dashboard', 'Welcome back!', 'success');
        }
    }
    
    /**
     * Show registration form
     */
    public function showRegister() {
        // Redirect if already logged in
        if (isset($_SESSION['user_id'])) {
            $this->redirect('account/dashboard');
        }
        
        $setting = $this->settingModel->getSiteSettings();
        
        $data = [
            'title' => 'Register | ' . $setting['name'],
            'setting' => $setting,
        ];
        
        $this->view('landing/register', $data);
    }
    
    /**
     * Handle registration
     */
    public function register() {
        $fullname = $this->input('fullname');
        $email = $this->input('email');
        $password = $this->input('password');
        $confirm_password = $this->input('confirm_password');
        
        // Validate
        if (empty($fullname) || empty($email) || empty($password)) {
            $this->redirect('register', 'Please fill all fields', 'danger');
        }
        
        if ($password !== $confirm_password) {
            $this->redirect('register', 'Passwords do not match', 'danger');
        }
        
        if (strlen($password) < 6) {
            $this->redirect('register', 'Password must be at least 6 characters', 'danger');
        }
        
        // Check if email exists
        if ($this->userModel->emailExists($email)) {
            $this->redirect('register', 'Email already registered', 'danger');
        }
        
        // Register user
        $userData = [
            'fullname' => $fullname,
            'email' => $email,
            'password' => $password,
            'balance' => 0,
            'status' => 'active',
            'role' => 'user'
        ];
        
        $userId = $this->userModel->register($userData);
        
        if ($userId) {
            $this->redirect('login', 'Registration successful! Please login', 'success');
        } else {
            $this->redirect('register', 'Registration failed. Please try again', 'danger');
        }
    }
    
    /**
     * Handle logout
     */
    public function logout() {
        session_destroy();
        $this->redirect('login', 'Logged out successfully', 'success');
    }
}