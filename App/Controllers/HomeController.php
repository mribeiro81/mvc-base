<?php

class HomeController extends Controller{

    public function index()
    {
        //Primeiro passo: Se precisar buscar dados do cando de dados
        $dados1 = [
            'imagem' => 'logo.png',
            'nome' => 'Manoel'
        ];

        $pessoa = new Pessoa();
        $dadosPessoa = $pessoa->obter();

        //Segundo passo: Carregar a view e levar os dados
        $this->view('index', $dados1, $dadosPessoa);
    }

    public function listar($param1 = null, $param2 = null)
    {
        echo 'Entrei no listar<br>';
        echo 'Parâmetro 1: '.$param1.'<br>';
        echo 'Parâmetro 2: '.$param2.'<br>';

    }

}