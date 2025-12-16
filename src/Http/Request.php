<?php

namespace Synod\Plonker\Http;

use Synod\Plonker\Support\Arr;

readonly class Request
{
    public function __construct(
        private array $queries,
        private array $posts,
        private array $files,
        private array $servers,
        private array $cookies
    ) {
    }

    public static function fromGlobals(): self
    {
        return new self($_GET, $_POST, $_FILES, $_SERVER, $_COOKIE);
    }

    public function query(string $key, $default = null)
    {
        return Arr::get($this->queries, $key, $default);
    }

    public function post(string $key, $default = null)
    {
        return Arr::get($this->posts, $key, $default);
    }

    public function file(string $key)
    {
        return Arr::get($this->files, $key);
    }

    public function server(string $key, $default = null)
    {
        return Arr::get($this->servers, $key, $default);
    }

    public function cookie(string $key, $default = null)
    {
        return Arr::get($this->cookies, $key, $default);
    }

    public function getMethod(): string
    {
        return $this->server('REQUEST_METHOD');
    }

    public function getUri(): string
    {
        return (string)parse_url($this->server('REQUEST_URI'), PHP_URL_PATH);
    }
}
