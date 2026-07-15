<?php

namespace App\Controllers;

use App\Core\Controller;

final class PanelController extends Controller
{
    public function index(): void
    {
        ob_start();
        if(\Painel::logado()){
            $this->view('panel.layout');
        }else{
            $this->view('panel.login');
        }
        ob_end_flush();
    }
}

