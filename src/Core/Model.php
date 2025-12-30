<?php
namespace App\Core;

use App\Core\Database;

class Model {
    
    protected $table;
    protected $db;
    
    public function __construct() {
        $this->db = Database::connect();
    }
    
    /**
     * Find record by ID
     */
    public function find($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Get all records
     */
    public function all($orderBy = 'id', $order = 'ASC') {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy} {$order}";
        return $this->db->query($sql)->fetchAll();
    }
    
    /**
     * Find by column value
     */
    public function findBy($column, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = :value LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['value' => $value]);
        return $stmt->fetch();
    }
    
    /**
     * Get records where column equals value
     */
    public function where($column, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = :value";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['value' => $value]);
        return $stmt->fetchAll();
    }
    
    /**
     * Create new record
     */
    public function create($data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Update record by ID
     */
    public function update($id, $data) {
        $setParts = [];
        foreach (array_keys($data) as $column) {
            $setParts[] = "{$column} = :{$column}";
        }
        $setClause = implode(', ', $setParts);
        
        $sql = "UPDATE {$this->table} SET {$setClause} WHERE id = :id";
        $data['id'] = $id;
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    /**
     * Delete record by ID
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * Count records
     */
    public function count($column = '*', $where = null, $value = null) {
        if ($where && $value) {
            $sql = "SELECT COUNT({$column}) as total FROM {$this->table} WHERE {$where} = :value";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['value' => $value]);
        } else {
            $sql = "SELECT COUNT({$column}) as total FROM {$this->table}";
            $stmt = $this->db->query($sql);
        }
        
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    /**
     * Execute custom query
     */
    public function query($sql, $params = []) {
        return Database::query($sql, $params);
    }
    
    /**
     * Get first record
     */
    public function first($orderBy = 'id', $order = 'ASC') {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy} {$order} LIMIT 1";
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
    
    /**
     * Get last record
     */
    public function last($orderBy = 'id') {
        return $this->first($orderBy, 'DESC');
    }
}