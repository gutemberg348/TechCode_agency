<?php

namespace App\Core;

use RuntimeException;

final class View
{
    public static function render(string $view,array $data = []): void
    {
        $file = BASE_PROJECT.'/app/Views/'.str_replace('.','/',$view).'.php';
        if(!is_file($file)){
            throw new RuntimeException('View nao encontrada: '.$view);
        }

        extract($data,EXTR_SKIP);
        require $file;
    }
}

