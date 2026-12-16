<?php

class HomeController extends Controller{

    public function index(): void
    {
        $parametros1 = [
            'imagem' => 'logo.png',
            'nome' => 'Manoel'
        ];

        //Se precisar buscar dados do bando de dados 
        $pessoa = new Pessoa();
        $dadosPessoa = $pessoa->obter();
        
        //Carregar a view e levar os dados
        $this->view('index', $parametros1, $dadosPessoa);
    }

    public function listar(string|int $param1 = null, string|int $param2 = null): void
    {
        echo 'Entrei no listar<br>';
        echo 'Parâmetro 1: '.$param1.'<br>';
        echo 'Parâmetro 2: '.$param2.'<br>';

    }

}