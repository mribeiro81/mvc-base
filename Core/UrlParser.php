<?php

class UrlParser{

    public function __construct(
        private string $controllerPadrao = 'HomeController',
        private string $metodoPadrao = 'index',
    ) {}
    
    /**
     * Divide a URL em [controller, método, parâmetros].
     * Ex.: "usuario/editar/5" -> ["UsuarioController", "editar", ["5"]]
     */
    public function parsearUrl(string $url): array
    {
        $url = trim($url, '/');

        if ($url === '') {
            return [$this->controllerPadrao, $this->metodoPadrao, []];
        }

        $partes = explode('/', filter_var($url, FILTER_SANITIZE_URL));

        $controller = ucfirst(array_shift($partes)) . 'Controller';
        $metodo = array_shift($partes) ?: $this->metodoPadrao;

        return [$controller, $metodo, $partes];
    }

}