<?php

namespace Server\App\Repositories;

use Server\Config\DatabaseManager;

abstract class BaseRepository
{
    protected DatabaseManager $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = DatabaseManager::getInstance();
    }

    public function all(): array
    {
        $sql = "SELECT * FROM {$this->table}";
        return $this->db->query($sql);
    }

    public function allWithPagination(
        int $page = 1,
        int $perPage = 10,
        string $sort = 'id',
        string $order = 'ASC'
    ): array {
        $offset = ($page - 1) * $perPage;

        $allowedSort = $this->getAllowedSortFields();
        $sort = in_array($sort, $allowedSort) ? $sort : 'id';
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';

        $sql = "SELECT * FROM {$this->table} ORDER BY {$sort} {$order} LIMIT :limit OFFSET :offset";

        return $this->db->query($sql, [
            'limit' => $perPage,
            'offset' => $offset
        ]);
    }

    public function getTotalCount(): int
    {
        $result = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        return (int) $result[0]['total'];
    }

    public function find(string $id): ?array
    {
        $result = $this->db->query(
            "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id",
            ['id' => $id]
        );

        return $result[0] ?? null;
    }

    public function findBy(string $column, $value, string $operator = '='): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} {$operator} :value";
        return $this->db->query($sql, ['value' => $value]);
    }

    public function findOneBy(string $column, $value, string $operator = '='): ?array
    {
        $result = $this->findBy($column, $value, $operator);
        return $result[0] ?? null;
    }

    /**
     * A method to generate UUID v4 
     */
    protected function generateUuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    public function create(array $data): bool
    {
        if ((empty($data[$this->primaryKey]) || $data[$this->primaryKey] === '')) {
            $data[$this->primaryKey] = $this->generateUuid();
        }

        if (empty($data[$this->primaryKey])) {
            throw new \Exception('Primary key cannot be empty');
        }

        $id = $data[$this->primaryKey];
        unset($data[$this->primaryKey]);
        $data = [$this->primaryKey => $id] + $data;

        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";

        try {
            return $this->db->execute($sql, $data) > 0;
        } catch (\PDOException $e) {
            error_log("SQL Error in BaseRepository::create(): " . $e->getMessage());
            error_log("SQL: " . $sql);
            error_log("Data: " . print_r($data, true));
            throw $e;
        }
    }

    public function update(string $id, array $data): bool
    {
        $set = [];
        foreach (array_keys($data) as $column) {
            $set[] = "{$column} = :{$column}";
        }
        $set = implode(', ', $set);

        $data['id'] = $id;
        $sql = "UPDATE {$this->table} SET {$set} WHERE {$this->primaryKey} = :id";
        return $this->db->execute($sql, $data) > 0;
    }

    public function delete(string $id): bool
    {
        return $this->db->execute(
            "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id",
            ['id' => $id]
        ) > 0;
    }

    protected function getAllowedSortFields(): array
    {
        return ['id'];
    }
}
