<?php
namespace App\Controllers\Account;

use App\Core\Controller;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Setting;

class DashboardController extends Controller {
    
    private $userModel;
    private $transactionModel;
    private $settingModel;
    
    public function __construct() {
        $this->requireAuth(); // Must be logged in
        
        $this->userModel = new User();
        $this->transactionModel = new Transaction();
        $this->settingModel = new Setting();
    }
    
    /**
     * Display user dashboard
     */
    public function index() {
        $userId = $_SESSION['user_id'];
        
        // Get user data
        $user = $this->userModel->find($userId);
        
        // Get recent transactions
        $transactions = $this->transactionModel->getUserTransactions($userId, 10);
        
        // Get settings
        $setting = $this->settingModel->getSiteSettings();
        
        $data = [
            'title' => 'Dashboard | ' . $setting['name'],
            'user' => $user,
            'transactions' => $transactions,
            'setting' => $setting,
        ];
        
        $this->view('dashboard/dashboard', $data);
    }
}