<?php

class Conexao{

    private static $instancia;

    //Para impedir que seja instanciado mais de uma vez
    private function __construct(){}

    public static function getConexao(): object
    {
        try{
            if(!isset($instancia)){
                self::$instancia = new PDO('mysql:dbname='.DB_NAME.';host='.DB_HOST, DB_USER, DB_PASS);

                //Para visualizar erros de conexão
                self::$instancia->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }

            return self::$instancia;

        }catch(PDOException | Exception $e){
            null;
        }
    }

}