project-root/
|
|-- app/                          # Config & Core Setup only
|   |-- config.php
|   |-- init.php
|
|-- src/                          # All Application Logic
|   |-- Controllers/
|   |   |-- HomeController.php
|   |   |-- AuthController.php
|   |   |-- Account/
|   |       |-- DashboardController.php
|   |       |-- DepositController.php
|   |
|   |-- Models/
|   |   |-- User.php
|   |   |-- Transaction.php
|   |   |-- Setting.php
|   |   |-- Plan.php
|   |
|   |-- Core/
|   |   |-- Database.php
|   |   |-- Router.php
|   |   |-- Controller.php
|   |   |-- Model.php
|   |   |-- View.php
|   |   |-- Auth.php
|   |   |-- Validator.php
|   |
|   |-- Helpers/
|       |-- functions.php         # Your utility functions
|
|-- public/                       # Web Root (DocumentRoot points here)
|   |-- index.php                 # Entry point
|   |-- .htaccess
|   |-- assets/                   # CSS, JS, Images
|       |-- css/
|       |-- js/
|       |-- images/
|
|-- views/                        # All Templates
|   |-- landing/
|   |   |-- layout.php
|   |   |-- home.php
|   |   |-- about.php
|   |
|   |-- dashboard/
|   |   |-- layout.php
|   |   |-- dashboard.php
|   |
|   |-- admin/
|   |   |-- layout.php
|   |
|   |-- errors/
|       |-- 404.php
|
|-- storage/                      # For uploads, logs, cache
|   |-- uploads/
|   |-- logs/
|
|-- vendor/                       # PHPMailer and other libs
|   |-- PHPMailer/
|
|-- limiter_data/                 # Rate limiting data
|
|-- .htaccess                     # Root htaccess (security)