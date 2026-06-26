<?php

namespace Server\App\Http\Service;

use Server\App\Repositories\BaseRepository;

abstract class BaseService
{
    protected BaseRepository $repository;
    
    public function __construct(BaseRepository $repository)
    {
        $this->repository = $repository;
    }
    
    public function getAll(): array
    {
        return $this->repository->all();
    }
    
    public function getPaginated(
        int $page = 1,
        int $perPage = 10,
        string $sort = 'id',
        string $order = 'ASC'
    ): array {
        return $this->repository->allWithPagination($page, $perPage, $sort, $order);
    }
    
    public function getTotalCount(): int
    {
        return $this->repository->getTotalCount();
    }
    
    public function find(string $id): ?array
    {
        return $this->repository->find($id);
    }
    
    public function findBy(string $column, $value, string $operator = '='): array
    {
        return $this->repository->findBy($column, $value, $operator);
    }
    
    public function findOneBy(string $column, $value, string $operator = '='): ?array
    {
        return $this->repository->findOneBy($column, $value, $operator);
    }
    
    public function create(array $data): bool
    {
        return $this->repository->create($data);
    }
    
    public function update(string $id, array $data): bool
    {
        return $this->repository->update($id, $data);
    }
    
    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}