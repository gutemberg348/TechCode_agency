<?php

namespace App\Controllers;

use App\Core\Controller;

final class PanelPageController extends Controller
{
    public function show(string $route): void
    {
        $allowed = require BASE_PROJECT.'/routes/panel.php';
        $route = in_array($route,$allowed,true) ? $route : 'home';
        $this->view('panel.pages.'.$route,['route'=>$route]);
    }
}

