<?php

require_once "Data.php";

class Pessoa
{
    protected string $nome;
    protected string $cpf;
    protected string $sexo;
    protected Data $dataNascimento;

    public function __construct (

        string $nome,
        string $cpf,
        string $sexo,   
        int $dia,
        int $mes, 
        int $ano
    )
    {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->sexo = $sexo;
        $this->dataNascimento = new Data ($dia, $mes, $ano);
    }

    public function imprimir(): void{

        echo "Nome: $this->nome <br>";
        echo "cpf: $this->cpf <br>";
        echo "sexo: $this->sexo <br>";
        echo "Data de nascimento: " . $this->dataNascimento->toString() . " <br>";
    }

    public function getNome(): string{

    return $this->nome;
    }

    public function getCPF(): string{

    return $this->cpf;
    }

    public function getSexo(): string{

    return $this->sexo;
    }

    public function getDataNascimento(): Data{

    return $this->dataNascimento;
    }
}
?>