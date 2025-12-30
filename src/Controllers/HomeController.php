<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Setting;

class HomeController extends Controller {
    
    private $settingModel;
    private $planModel;
    
    public function __construct() {
        $this->settingModel = new Setting();
    }
    
    /**
     * Display homepage
     */
    public function index() {
        $setting = $this->settingModel->getSiteSettings();
        
        $data = [
            'title' => $setting['name'] . ' | Home',
            'setting' => $setting,
        ];
        
        $this->view('landing/home', $data);
    }
    
    /**
     * Display about page
     */
    public function about() {
        $setting = $this->settingModel->getSiteSettings();
        
        $data = [
            'title' => 'About Us | ' . $setting['name'],
            'setting' => $setting,
        ];
        
        $this->view('landing/about', $data);
    }
    
    /**
     * Display contact page
     */
    public function contact() {
        $setting = $this->settingModel->getSiteSettings();
        
        $data = [
            'title' => 'Contact Us | ' . $setting['name'],
            'setting' => $setting,
        ];
        
        $this->view('landing/contact', $data);
    }
    
    /**
     * Display plans page
     */
    public function plans() {
        $setting = $this->settingModel->getSiteSettings();
        $plans = $this->planModel->all();
        
        $data = [
            'title' => 'Investment Plans | ' . $setting['name'],
            'setting' => $setting,
            'plans' => $plans,
        ];
        
        $this->view('landing/plans', $data);
    }
}