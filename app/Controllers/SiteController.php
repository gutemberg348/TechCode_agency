<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ContactSetting;
use App\Models\Lead;
use Throwable;

final class SiteController extends Controller
{
    public function home(): void
    {
        \Painel::count();
        $leadEnviado = false;
        if(isset($_POST['acao'])){
            (new Lead())->create($_POST);
            $leadEnviado = true;
        }
        $telefone = $this->phone();
        $this->view('site.home',[
            'leadEnviado'=>$leadEnviado,
            'numeroTelefone'=>$telefone !== '' ? $telefone : '(00) 0000-0000'
        ]);
    }

    public function portfolio(): void
    {
        $this->view('site.portfolio');
    }

    public function ceo(): void
    {
        $this->view('site.ceo');
    }

    public function contact(): void
    {
        $telefone = preg_replace('/\D/','',$this->phone());
        $mensagem = rawurlencode('Ola, quero saber sobre os servicos da Tech-Code.');
        $this->view('site.contact',[
            'telefone'=>$telefone,
            'whatsappUrl'=>$telefone !== '' ? 'https://wa.me/'.$telefone.'?text='.$mensagem : 'index.php#home'
        ]);
    }

    public function resume(): void
    {
        $telefone = preg_replace('/\D/','',$this->phone());
        $mensagem = rawurlencode('Ola Guto, vi seu portfolio e quero conversar sobre produto, sistema ou IA aplicada.');
        $this->view('site.resume',[
            'baseUrl'=>INCLUDE_URL,
            'telefoneContato'=>$telefone,
            'whatsappUrl'=>$telefone !== '' ? 'https://wa.me/'.$telefone.'?text='.$mensagem : '#contato-dev'
        ]);
    }

    private function phone(): string
    {
        try{
            return (new ContactSetting())->phone();
        }catch(Throwable $exception){
            return '';
        }
    }
}

