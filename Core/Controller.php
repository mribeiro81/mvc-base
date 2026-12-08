<?php

class Controller{

    protected function view($nomeView, $dados1 = [], $dados2 = [])
    {
        require_once dirname(__DIR__) .'/App/Views/template.php';
    }

    protected function loadView($nomeView, $dados1 = [], $dados2 = [])
    {
        //Tranforma o elementos de um array em variáveis
        extract($dados1);

        require_once dirname(__DIR__) .'/App/Views/'.$nomeView.'.php';
    }

}