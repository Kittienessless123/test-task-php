<?php

namespace Server\App\Core\Http;

class Request
{
    private array $get;
    private array $post;
    private array $server;
    private array $files;
    private array $cookies;
    
    public function __construct()
    {
        $this->get = $_GET;
        $this->post = $_POST;
        $this->server = $_SERVER;
        $this->files = $_FILES;
        $this->cookies = $_COOKIE;
    }
    
    public function get(string $key, $default = null)
    {
        return $this->get[$key] ?? $default;
    }
    
    public function post(string $key, $default = null)
    {
        return $this->post[$key] ?? $default;
    }
    
    public function input(string $key, $default = null)
    {
        return $this->post[$key] ?? $this->get[$key] ?? $default;
    }
    
    public function all(): array
    {
        return array_merge($this->get, $this->post);
    }
    
    public function method(): string
    {
        return $this->server['REQUEST_METHOD'] ?? 'GET';
    }
    
    public function isPost(): bool
    {
        return $this->method() === 'POST';
    }
    
    public function isGet(): bool
    {
        return $this->method() === 'GET';
    }
    
    public function uri(): string
    {
        return parse_url($this->server['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    }
    
    public function query(): array
    {
        parse_str($this->server['QUERY_STRING'] ?? '', $query);
        return $query;
    }
    
    public function has(string $key): bool
    {
        return isset($this->post[$key]) || isset($this->get[$key]);
    }
    
    public function header(string $key, $default = null)
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $key));
        return $this->server[$key] ?? $default;
    }
    
    public function ip(): string
    {
        return $this->server['REMOTE_ADDR'] ?? '0.0.0.0';
    }
    
    public function userAgent(): string
    {
        return $this->server['HTTP_USER_AGENT'] ?? '';
    }
}