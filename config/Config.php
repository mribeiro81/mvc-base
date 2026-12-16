<?php

final readonly class Config{

    public static function getConfig(): void
    {
        foreach (file(dirname(__DIR__) .'/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linha) 
        {
            $linha = trim($linha);
            if($linha === '' || str_starts_with($linha, '#') || !str_contains($linha, '=')){
                continue;
            }

            [$chave, $valor] = array_map(trim(...), explode('=', $linha, 2));

            if(getenv($chave) === false){       
                define($chave, trim($valor));        
            }

        }        
        
    }

}