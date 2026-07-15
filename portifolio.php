<?php
require_once __DIR__.'/config.php';
$router = require __DIR__.'/routes/web.php';
$router->dispatch('portfolio');
