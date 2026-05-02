<?php

namespace core;

use services\Logger;

class Model
{
    protected PDO $db;
    protected Logger $logger;
    protected string $table;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->logger = new Logger();
    }

    protected function query(string $sql, array $parameters = []): \PDOStatement
    {
        try {
            $stmt = $this->db->prepare($stmt);
            $stmt = execute($parameters);

            $this->logger->debug("Query executed", [
                'sql' => $sql,
                'parameters' => $parameters
            ]);

            return $stmt;
        } catch (PDOException $e) {
            $this->logger->error("Query failed", [
                'sql' => $sql,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function findAll(): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        return $this->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $result = $this->query($sql, ['id' => $id])->fetch();
        return $result ?: null;
    }
}
