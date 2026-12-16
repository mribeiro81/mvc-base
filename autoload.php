<?php

spl_autoload_register(function($nomeArquivo){
    
    if(file_exists(__DIR__.'/config/'.$nomeArquivo.'.php')){        
        require_once __DIR__ .'/config/'.$nomeArquivo.'.php';
    }

    if(file_exists(__DIR__.'/Core/'.$nomeArquivo.'.php')){
        require_once __DIR__ .'/Core/'.$nomeArquivo.'.php';
    }

    if(file_exists(__DIR__.'/DataBase/'.$nomeArquivo.'.php')){        
        require_once __DIR__ .'/DataBase/'.$nomeArquivo.'.php';
    }
    
    if(file_exists(__DIR__ .'/App/Controllers/'.$nomeArquivo.'.php')){
        require_once __DIR__ .'/App/Controllers/'.$nomeArquivo.'.php';
    }

    if(file_exists(__DIR__ .'/App/Models/'.$nomeArquivo.'.php')){
        require_once __DIR__ .'/App/Models/'.$nomeArquivo.'.php';
    }

});