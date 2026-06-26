<?php

namespace Server\App\Core\Http;


class Response
{

  private int $statusCode = 200;
  private array $headers = [];
  private $content;

  public function setStatusCode(int $code): self
  {
    $this->statusCode = $code;
    return $this;
  }

  public function setHeader(string $key, string $value): self
  {
    $this->headers[$key] = $value;
    return $this;
  }

  public function json(array $data): void
  {
    $this->setHeader('Content-Type', 'application/json');
    $this->content = json_encode($data);
    $this->send();
  }

  public function html(string $html): void
  {
    $this->setHeader('Content-Type', 'text/html; charset=utf-8');
    $this->content = $html;
    $this->send();
  }

  public function redirect(string $url, int $statusCode = 302): void
  {
    $this->setStatusCode($statusCode);
    $this->setHeader('Location', $url);
    $this->send();
  }

  public function send(): void
  {
    http_response_code($this->statusCode);

    foreach ($this->headers as $key => $value) {
      header("{$key}: {$value}");
    }

    echo $this->content;
    exit;
  }
}
