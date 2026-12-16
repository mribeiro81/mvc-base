<?php

class Router
{
    public const DEFAULT_CONTROLLER = 'HomeController';
    public const DEFAULT_METHOD = 'index';
    public const NOT_FOUND_CONTROLLER = 'NotFoundController';

    public function __construct(private UrlParser $parser){}

    public function run(): void
    {
        [$controller, $metodo, $parametros] = $this->parser->parsearUrl($_GET['pag'] ?? '');

        if (!$this->controllerExiste($controller)) {
            $controller = self::NOT_FOUND_CONTROLLER;
            $metodo = self::DEFAULT_METHOD;
            $parametros = [];
        }

        $instancia = $this->instanciarController($controller);
        $metodo = $this->resolverMetodo($instancia, $metodo);

        $instancia->$metodo(...$parametros);
    }

    private function controllerExiste(string $controller): bool
    {
        return file_exists($this->obterCaminho($controller));
    }

    private function instanciarController(string $controller): object
    {
        if (!class_exists($controller)) {
            $this->dispararErro();
        }

        return new $controller();
    }

    /**
     * Retorna o método solicitado ou, se ele não existir, o método padrão.
     */
    private function resolverMetodo(object $instancia, string $metodo): string
    {
        if ($this->metodoPermitido($instancia, $metodo)) {
            return $metodo;
        }

        if (method_exists($instancia, self::DEFAULT_METHOD)) {
            return self::DEFAULT_METHOD;
        }

        $this->dispararErro();
    }

    private function metodoPermitido(object $instancia, string $metodo): bool
    {
        return method_exists($instancia, $metodo)
            && !str_starts_with($metodo, '__')
            && is_callable([$instancia, $metodo]);
    }

    private function obterCaminho(string $controller): string
    {
        return dirname(__DIR__) . '/App/Controllers/' . $controller . '.php';
    }

    private function dispararErro(): never
    {
        http_response_code(500);
        echo 'Erro, tente novamente mais tarde.';
        exit();
    }
}