<?php

namespace Server\App\Core\Exceptions;

class  HttpException extends \Exception
{
  public const CONTINUE = 100;
  public const SWITCHING_PROTOCOLS = 101;

  public const OK = 200;
  public const CREATED = 201;
  public const ACCEPTED = 202;
  public const NO_CONTENT = 204;

  public const MOVED_PERMANENTLY = 301;
  public const FOUND = 302;
  public const NOT_MODIFIED = 304;
  public const TEMPORARY_REDIRECT = 307;

  public const BAD_REQUEST = 400;
  public const UNAUTHORIZED = 401;
  public const FORBIDDEN = 403;
  public const NOT_FOUND = 404;
  public const METHOD_NOT_ALLOWED = 405;
  public const CONFLICT = 409;
  public const UNPROCESSABLE_ENTITY = 422;
  public const TOO_MANY_REQUESTS = 429;

  public const INTERNAL_SERVER_ERROR = 500;
  public const NOT_IMPLEMENTED = 501;
  public const BAD_GATEWAY = 502;
  public const SERVICE_UNAVAILABLE = 503;
  public const GATEWAY_TIMEOUT = 504;

  private const MESSAGES = [
    self::CONTINUE => 'Continue',
    self::SWITCHING_PROTOCOLS => 'Switching Protocols',

    self::OK => 'OK',
    self::CREATED => 'Created',
    self::ACCEPTED => 'Accepted',
    self::NO_CONTENT => 'No Content',

    self::MOVED_PERMANENTLY => 'Moved Permanently',
    self::FOUND => 'Found',
    self::NOT_MODIFIED => 'Not Modified',
    self::TEMPORARY_REDIRECT => 'Temporary Redirect',

    self::BAD_REQUEST => 'Bad Request',
    self::UNAUTHORIZED => 'Unauthorized',
    self::FORBIDDEN => 'Forbidden',
    self::NOT_FOUND => 'Not Found',
    self::METHOD_NOT_ALLOWED => 'Method Not Allowed',
    self::CONFLICT => 'Conflict',
    self::UNPROCESSABLE_ENTITY => 'Unprocessable Entity',
    self::TOO_MANY_REQUESTS => 'Too Many Requests',

    self::INTERNAL_SERVER_ERROR => 'Internal Server Error',
    self::NOT_IMPLEMENTED => 'Not Implemented',
    self::BAD_GATEWAY => 'Bad Gateway',
    self::SERVICE_UNAVAILABLE => 'Service Unavailable',
    self::GATEWAY_TIMEOUT => 'Gateway Timeout',
  ];

  public function __construct(
    int $code = self::INTERNAL_SERVER_ERROR,
    ?string $message = null,
    ?\Throwable $previous = null
  ) {
    $message = $message ?? (self::MESSAGES[$code] ?? 'Unknown Error');
    parent::__construct($message, $code, $previous);
  }

  public function getMessageIfNotFound(): ?string
  {
    return $this->getCode() === self::NOT_FOUND ? $this->getMessage() : null;
  }

  public function log(): void
  {
    $logMessage = sprintf(
      "[%s] ERROR %d: %s\n",
      date('Y-m-d H:i:s'),
      $this->getCode(),
      $this->getMessage()
    );
    error_log($logMessage);
  }
}
