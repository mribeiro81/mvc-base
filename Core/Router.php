<?php

class Router{

    const DEFAULT_CONTROLLER = 'HomeController';
    const DEFAULT_METHOD = 'index';
    const NOT_FOUND_CONTROLLER = 'NotFoundController';

    public function __construct()
    {
        $this->run();
    }

    public function run()
    {
        $parametros = [];

        // Valores padrão, usados quando a URL não informa controller nem método
        $controller = self::DEFAULT_CONTROLLER;
        $metodo = self::DEFAULT_METHOD;

        // Rota solicitada (parâmetro "pag"); string vazia quando ausente
        $url = $_GET['pag'] ?? '';

        // Remove barras no início e no fim 
        $url = trim($url, '/');

        if(!empty($url)){
            // Remove caracteres inválidos em URLs e divide a rota em segmentos:
            // [controller, método, parâmetro1, parâmetro2, ...]
            $partes = explode('/', filter_var($url, FILTER_SANITIZE_URL));

            // 1º segmento: nome do controller (ex.: "usuario" -> "UsuarioController")
            $controller = ucfirst($partes[0]).'Controller';

            // Descarta o segmento do controller, já utilizado.
            // Com isso, o método passa a ocupar o índice 0, dispensando
            // verificações adicionais de posição
            array_shift($partes);

            // 2º segmento: nome do método; na ausência dele, usa o método padrão,
            // que todo controller deve implementar
            $metodo = !empty($partes[0]) ? $partes[0] : self::DEFAULT_METHOD;

            // Descarta o segmento do método, se ele foi informado.
            // Só pode haver parâmetros quando há um método explícito para recebê-los
            if(!empty($partes[0])){
                array_shift($partes);
            }

            // Os segmentos restantes são os parâmetros do método (podem ser vários)
            $parametros = $partes;

        }

        // Monta o caminho do arquivo do controller na pasta Controllers
        $caminho = $this->obterCaminho($controller);

        // Controller inexistente: redireciona para o NotFoundController, método padrão
        if(!file_exists($caminho)){
            $controller = self::NOT_FOUND_CONTROLLER;
            $metodo = self::DEFAULT_METHOD;

            // Desnecessário: o autoload.php resolve o caminho e carrega a classe
            //$caminho = $this->obterCaminho($controller);
        }

        // Desnecessário: o autoload.php já inclui o arquivo da classe
        //require_once $caminho;


        // Classe do controller não encontrada: dispara erro 500
        if(!class_exists($controller)){
            $this->dispararErro();
        }

        // Instancia o controller
        $instancia = new $controller();

        // Método solicitado não existe no controller
        if(!method_exists($instancia, $metodo)){

            // Recorre ao método padrão; se nem ele existir (esquecimento
            // na implementação do controller), dispara erro
            if(method_exists($instancia, self::DEFAULT_METHOD)){
                $metodo = self::DEFAULT_METHOD;
            }else{
                $this->dispararErro();
            }
        }

        // Executa o método, repassando os parâmetros da URL como argumentos
        $instancia->$metodo(...$parametros);

    }

    private function obterCaminho($controller)
    {
        return dirname(__DIR__).'/App/Controllers/'.$controller.'.php';
    }

    private function dispararErro()
    {
        http_response_code(500);
        echo 'Erro, tente novamente mais tarde.';
        exit();
    }
}