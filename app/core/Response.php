<?php
declare(strict_types=1);

namespace App\Core;

final class Response
{
    private int $status = 200;
    private array $headers = [];
    private string $content = '';

    public function status(int $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function statusCode(): int
    {
        return $this->status;
    }

    public function header(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        return $this;
    }

    public function json(mixed $data, int $status = 200): self
    {
        return $this->status($status)
            ->header('Content-Type', 'application/json; charset=UTF-8')
            ->setContent(json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }

    public function xml(string $xml, int $status = 200): self
    {
        return $this->status($status)->header('Content-Type', 'application/xml; charset=UTF-8')->setContent($xml);
    }

    public function text(string $text, int $status = 200): self
    {
        return $this->status($status)->header('Content-Type', 'text/plain; charset=UTF-8')->setContent($text);
    }

    public function setContent(string $content): self
    {
        $this->content = $content;
        return $this;
    }

    public function send(): static
    {
        if (!headers_sent()) {
            http_response_code($this->status);
            foreach ($this->headers as $name => $value) {
                header($name . ': ' . $value);
            }
        }
        echo $this->content;
        return $this;
    }
}
