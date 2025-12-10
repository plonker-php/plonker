<?php

namespace Synod\Plonker\Http;

readonly class Request
{
    public function __construct(
        private array $queryParameters,
        private array $postParameters,
        private array $fileParameters,
        private array $serverParameters,
        private array $cookies
    ) {
    }

    public static function fromGlobals(): self
    {
        return new self($_GET, $_POST, $_FILES, $_SERVER, $_COOKIE);
    }

    public function query(string $key, $default = null)
    {
        return $this->queryParameters[$key] ?? $default;
    }

    public function post(string $key, $default = null)
    {
        return $this->postParameters[$key] ?? $default;
    }

    public function file(string $key)
    {
        return $this->fileParameters[$key] ?? null;
    }

    public function server(string $key, $default = null)
    {
        return $this->serverParameters[$key] ?? $default;
    }

    public function cookie(string $key, $default = null)
    {
        return $this->cookies[$key] ?? $default;
    }

    public function method()
    {
        return $this->server('REQUEST_METHOD');
    }

    public function path()
    {
        return parse_url($this->server('REQUEST_URI'), PHP_URL_PATH);
    }
}
