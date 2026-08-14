<?php

require_once "Pessoa.php";
require_once "Data.php";

class Cliente extends Pessoa
{

    private Data $dataCadastro;
    private string $preferencias;

    public function __construct(
        string $nome,
        string $cpf,
        string $sexo,
        int $dia,
        int $mes,
        int $ano,
        string $preferencias = "Nenhuma"
    ) 
    {
        parent::__construct(
            $nome,
            $cpf,
            $sexo,
            $dia,
            $mes,
            $ano
        );

        $this->dataCadastro = new Data((int)date('d'), (int)date('m'), (int)date('Y'));
        $this->preferencias = $preferencias;
    }

    public function getDataCadastro(): Data
    {
        return $this->dataCadastro;
    }

    public function setDataCadastro(Data $dataCadastro): void
    {
        $this->dataCadastro = $dataCadastro;
    }

    public function getPreferencias(): string
    {
        return $this->preferencias;
    }

    public function setPreferencias(string $preferencias): void
    {
        $this->preferencias = $preferencias;
    }

    public function setPreferencias(string $preferencias): void
    {
        $this->preferencias = $preferencias;
    }

    public function imprimir(): void
    {
        parent::imprimir();
        echo "Data de Cadastro: " . $this->dataCadastro->toString() . "<br>";
        echo "Preferências: " . $this->preferencias . "<br>";
    }



}




?>