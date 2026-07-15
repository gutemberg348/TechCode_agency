<?php

if(session_status() !== PHP_SESSION_ACTIVE){
    session_start();
}

date_default_timezone_set('America/Sao_Paulo');

spl_autoload_register(function($class){
    $prefix = 'App\\';
    if(strncmp($class,$prefix,strlen($prefix)) === 0){
        $relative = substr($class,strlen($prefix));
        $file = __DIR__.'/'.str_replace('\\','/',$relative).'.php';
        if(is_file($file)){
            require_once $file;
        }
        return;
    }

    $legacy = [
        'Mysql'=>dirname(__DIR__).'/classes/Mysql.php',
        'Painel'=>__DIR__.'/Support/Painel.php'
    ];
    if(isset($legacy[$class]) && is_file($legacy[$class])){
        require_once $legacy[$class];
    }
});

