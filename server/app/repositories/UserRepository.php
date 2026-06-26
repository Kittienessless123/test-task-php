<?php

namespace Server\App\Repositories;

use Server\App\Models\User;

class UserRepository extends BaseRepository
{
    protected string $table = 'users';
    protected string $primaryKey = 'id';
    
    public function __construct()
    {
        parent::__construct();
    }
    
    protected function getAllowedSortFields(): array
    {
        return ['id', 'login', 'first_name', 'last_name', 'gender', 'birth_date', ];
    }
    
    public function findAll(): array
    {
        $data = $this->all();
        
        $users = [];
        foreach ($data as $row) {
            $users[] = $this->hydrate($row);
        }
        
        return $users;
    }
    
    public function findAllWithPagination(
        int $page = 1,
        int $perPage = 10,
        string $sort = 'id',
        string $order = 'ASC'
    ): array {
        $data = $this->allWithPagination($page, $perPage, $sort, $order);
        
        $users = [];
        foreach ($data as $row) {
            $users[] = $this->hydrate($row);
        }
        
        return $users;
    }
    
    public function findByLogin(string $login): ?User
    {
        $data = $this->findOneBy('login', $login);
        return $data ? $this->hydrate($data) : null;
    }
    
   
    public function findById(string $id): ?User
    {
        $data = $this->find($id);
        return $data ? $this->hydrate($data) : null;
    }
    
    public function isLoginExists(string $login, ?string $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE login = :login";
        $params = ['login' => $login];
        
        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $result = $this->db->query($sql, $params);
        return (int) $result[0]['count'] > 0;
    }

    
    public function createUser(array $data): bool
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
        if (empty($data['birth_date'])) {
            $data['birth_date'] = null;
        }
        
        return $this->create($data);
    }
    
    public function updateUser(string $id, array $data): bool
    {
        if (!empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        
        if (empty($data['birth_date'])) {
            $data['birth_date'] = null;
        }
        
        return $this->update($id, $data);
    }
    
    private function hydrate(array $data): User
    {
        $user = new User();
        $user->setId($data['id']);
        $user->setLogin($data['login']);
        $user->setPassword($data['password']);
        $user->setFirstName($data['first_name']);
        $user->setLastName($data['last_name']);
        $user->setGender($data['gender']);
        $user->setBDate($data['birth_date'] ?? null);
        return $user;
    }
}