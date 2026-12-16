<?php

class Controller{

    protected function view(string $nomeView, array $parametros1 = [], array $parametros2 = []): void
    {
        require_once dirname(__DIR__) .'/App/Views/template.php';
    }

    protected function loadView(string $nomeView, array $parametros1 = [], array $parametros2 = []): void
    {
        //Tranforma os elementos de um array em variáveis
        extract($parametros1);

        require_once dirname(__DIR__) .'/App/Views/'.$nomeView.'.php';
    }

}