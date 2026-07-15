<?php

namespace App\Core;

use RuntimeException;

final class Router
{
    private array $routes = [];

    public function add(string $name,callable $handler): self
    {
        $this->routes[$name] = $handler;
        return $this;
    }

    public function dispatch(string $name): void
    {
        if(!isset($this->routes[$name])){
            throw new RuntimeException('Rota nao encontrada: '.$name);
        }
        call_user_func($this->routes[$name]);
    }
}

