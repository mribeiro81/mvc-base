<?php

class Pessoa{

    private $conexao;

    public function __construct(object|null $conexao = null)
    {
        $this->conexao = $conexao ?? Conexao::getConexao();
    }

    public function obter(): array
    {
        try{
            $sql = $this->conexao->prepare("select * from pessoa");
            $sql->execute();
            $dados = $sql->fetchAll(PDO::FETCH_ASSOC);
            return $dados;
        }catch(PDOException | Exception $e){
            return $array;
        }
    }

}