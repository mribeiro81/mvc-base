<?php

require_once dirname(__DIR__) . '/autoload.php';
Config::getConfig();
$parser = new UrlParser();
$router = new Router($parser);
$router->run();