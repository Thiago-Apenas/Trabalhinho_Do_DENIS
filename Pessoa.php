<?php

require_once "Data.php";

class Pessoa
{
    private string $nome;
    private string $cpf;
    private string $sexo;
    private Data $dataNascimento;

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

    

    public function getNome(): string{

        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    public function getCPF(): string{

        return $this->cpf;
    }

    public function setCpf(string $cpf): void
    {
        $this->cpf = $cpf;
    }

    public function getSexo(): string{

    return $this->sexo;
    }

    public function setSexo(string $sexo): void
    {
        $this->sexo = $sexo;
    }


    public function getDataNascimento(): Data{

    return $this->dataNascimento;
    }

    public function setDataNascimento(Data $dataNascimento): void
    {
        $this->dataNascimento = $dataNascimento;
    }

   

    public function imprimir(): void{

        echo "Nome: $this->nome <br>";
        echo "cpf: $this->cpf <br>";
        echo "sexo: $this->sexo <br>";
        echo "Data de nascimento: " . $this->dataNascimento->toString() . " <br>";
    }
}
?>