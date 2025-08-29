<?php
// Check if ROOT_PATH is defined, if not define it
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(dirname(__FILE__)));
}
require_once ROOT_PATH . '/config/config.php';

abstract class Database {
    protected $pdo;
    protected $table;
    protected $primaryKey;

    public function __construct($table, $primaryKey = 'id') {
        global $pdo;
        $this->pdo = $pdo;
        $this->table = $table;
        $this->primaryKey = $primaryKey;
    }

    // Create - Insert new record
    public function create($data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->pdo->prepare($sql);
        
        try {
            $stmt->execute($data);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception("Create failed: " . $e->getMessage());
        }
    }

    // Read - Get all records
    public function readAll() {
        $sql = "SELECT * FROM {$this->table}";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Read - Get single record by ID
    public function readById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // Update - Update existing record
    public function update($id, $data) {
        $setClause = '';
        foreach (array_keys($data) as $column) {
            $setClause .= "{$column} = :{$column}, ";
        }
        $setClause = rtrim($setClause, ', ');
        
        $sql = "UPDATE {$this->table} SET {$setClause} WHERE {$this->primaryKey} = :id";
        $data['id'] = $id;
        
        $stmt = $this->pdo->prepare($sql);
        
        try {
            return $stmt->execute($data);
        } catch (PDOException $e) {
            throw new Exception("Update failed: " . $e->getMessage());
        }
    }

    // Delete - Delete record by ID
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->pdo->prepare($sql);
        
        try {
            return $stmt->execute(['id' => $id]);
        } catch (PDOException $e) {
            throw new Exception("Delete failed: " . $e->getMessage());
        }
    }

    // Search - Search records by field
    public function search($field, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE {$field} LIKE :value";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['value' => "%{$value}%"]);
        return $stmt->fetchAll();
    }
}
?>