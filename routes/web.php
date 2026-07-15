<?php

use App\Controllers\SiteController;
use App\Core\Router;

$controller = new SiteController();
$router = new Router();
$router->add('home',[$controller,'home']);
$router->add('portfolio',[$controller,'portfolio']);
$router->add('ceo',[$controller,'ceo']);
$router->add('contact',[$controller,'contact']);
$router->add('resume',[$controller,'resume']);
return $router;

