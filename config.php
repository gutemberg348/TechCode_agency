<?php
require_once __DIR__.'/app/bootstrap.php';

$baseUrlAmbiente = getenv('TECHCODE_BASE_URL');
defined('INCLUDE_URL') || define('INCLUDE_URL',$baseUrlAmbiente ? rtrim($baseUrlAmbiente,'/').'/' : 'http://localhost/meu_site/');
defined('INCLUDE_URL_PAINEL') || define('INCLUDE_URL_PAINEL',INCLUDE_URL.'painel/');
defined('BASE_DIR_PAINEL') || define('BASE_DIR_PAINEL',__DIR__.'/painel');
defined('BASE_PROJECT') || define('BASE_PROJECT',__DIR__);

// BANCO DE DADOS
defined('HOST') || define('HOST',getenv('TECHCODE_DB_HOST') ? getenv('TECHCODE_DB_HOST') : 'localhost');
defined('DATABASE') || define('DATABASE',getenv('TECHCODE_DB_NAME') ?: 'techcode');
defined('USER') || define('USER',getenv('TECHCODE_DB_USER') ?: 'root');
defined('PASSWORD') || define('PASSWORD',getenv('TECHCODE_DB_PASSWORD') ?: '');

// funcoes ESPECIAIS
function pegaCargo($indice){
    return Painel::$cargo[$indice];
}
function menuActive($par){
    $url = isset($_GET['url']) ? explode('/',$_GET['url'])[0] : INCLUDE_URL_PAINEL;
    if($url == $par){
        echo 'active-main';
    }
}
?>
