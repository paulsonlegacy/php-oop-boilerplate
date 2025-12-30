<?php
namespace App\Models;

use App\Core\Model;

class User extends Model {
    
    protected $table = 'users';
    
    /**
     * Find user by email
     */
    public function findByEmail($email) {
        return $this->findBy('email', $email);
    }
    
    /**
     * Check if email exists
     */
    public function emailExists($email) {
        $user = $this->findByEmail($email);
        return $user ? true : false;
    }
    
    /**
     * Verify user login
     */
    public function verifyLogin($email, $password) {
        $user = $this->findByEmail($email);
        
        if (!$user) {
            return false;
        }
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
    
    /**
     * Create new user with hashed password
     */
    public function register($data) {
        // Hash password
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Set defaults
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['status'] = $data['status'] ?? 'active';
        $data['role'] = $data['role'] ?? 'user';
        
        return $this->create($data);
    }
    
    /**
     * Get user's total balance
     */
    public function getBalance($userId) {
        $user = $this->find($userId);
        return $user ? $user['balance'] : 0;
    }
    
    /**
     * Update user balance
     */
    public function updateBalance($userId, $amount) {
        $sql = "UPDATE {$this->table} SET balance = balance + :amount WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'amount' => $amount,
            'id' => $userId
        ]);
    }
    
    /**
     * Get all users with pagination
     */
    public function paginate($page = 1, $perPage = 20) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM {$this->table} 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
}