<?php
namespace App\Models;

use App\Core\Model;

class Transaction extends Model {
    
    protected $table = 'transactions';
    
    /**
     * Get user transactions
     */
    public function getUserTransactions($userId, $limit = null) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = :user_id 
                ORDER BY created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT :limit";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        
        if ($limit) {
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get transactions by type
     */
    public function getByType($userId, $type) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = :user_id AND type = :type 
                ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'type' => $type
        ]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get pending transactions
     */
    public function getPending($userId = null) {
        if ($userId) {
            $sql = "SELECT * FROM {$this->table} 
                    WHERE user_id = :user_id AND status = 'pending' 
                    ORDER BY created_at DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['user_id' => $userId]);
        } else {
            $sql = "SELECT * FROM {$this->table} 
                    WHERE status = 'pending' 
                    ORDER BY created_at DESC";
            
            $stmt = $this->db->query($sql);
        }
        
        return $stmt->fetchAll();
    }
    
    /**
     * Create transaction
     */
    public function createTransaction($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['status'] = $data['status'] ?? 'pending';
        
        return $this->create($data);
    }
}