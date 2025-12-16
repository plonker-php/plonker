<?php

namespace Synod\Plonker\Http;

class Response
{
    public function __construct(
        private int $statusCode,
        private string $content,
        private array $headers,
    ) {
        if ($this->statusCode < 100 || $this->statusCode > 600) {
            throw new \InvalidArgumentException('Invalid response status code');
        }
    }

    public static function new(int $status, string $content, array $headers = []): Response
    {
        return new self($status, $content, $headers);
    }

    public function send(): void
    {
        if (headers_sent()) {
            return;
        }

        if ($this->statusCode) {
            header("HTTP/1.1 {$this->statusCode} OK");
        }

        foreach ($this->headers as $name => $value) {
            header(sprintf('%s: %s', $name, $value));
        }

        echo $this->content;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function withStatusCode(int $status): self
    {
        $this->statusCode = $status;
        return $this;
    }

    public function setHeaders(array $headers): self
    {
        $this->headers = $headers;
        return $this;
    }

    public function setContent(string $content): self
    {
        $this->content = $content;
        return $this;
    }

    public function withHeader(string $key, string $value): self
    {
        $this->headers[$key] = $value;
        return $this;
    }
}
