<?php

namespace Server\App\Http\Controller;

use Server\App\Http\Service\BaseService;
use Server\App\Models\Model;
use Server\App\Core\Exceptions\HttpException;

abstract class BaseController
{
    protected BaseService $service;
    
    public function __construct(BaseService $service)
    {
        $this->service = $service;
    }
    
    public function getAll(): array
    {
        return $this->service->getAll();
    }
    
    public function getOneById(int $id): ?array
    {
        return $this->service->find($id);
    }
    
    public function addOne(array $data): bool
    {
        return $this->service->create($data);
    }
    
    public function updateOne(int $id, array $data): bool
    {
        return $this->service->update($id, $data);
    }
    
    public function deleteOne(int $id): bool
    {
        return $this->service->delete($id);
    }
    
    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
    
    protected function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    protected function successResponse(array $data = [], string $message = 'Success'): void
    {
        $this->jsonResponse([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }
    
    protected function errorResponse(string $message, int $statusCode = 400): void
    {
        $this->jsonResponse([
            'success' => false,
            'message' => $message
        ], $statusCode);
    }
    
    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
    
    protected function getFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}