<?php

require_once "Pessoa.php";
require_once "Data.php";

class Vendedor extends Pessoa
{
    private float $salario;
    private float $comissao;

    public function __construct(
        string $nome,
        string $cpf,
        string $sexo,
        Data $data,
        float $salario,
        float $comissao
    )

    {

        parent::__construct(
            $nome,
            $cpf,
            $sexo,
            $data->getDia(),
            $data->getMes(),
            $data->getAno()
        );

        $this->salario = $salario;
        $this->comissao = $comissao;
    }

    public function getSalario(): float{
        return $this->salario;
    }

    public function setSalario(float $salario): void{
        $this->salario = $salario;
    }

    public function getComissao(): float{
        return $this->comissao;
    }

    public function setComissao(float $comissao): void{
        $this->comissao = $comissao;
    }


    public function imprimir(): void{
        parent::imprimir();
        echo "Salário R$ " . number_format($this->salario, 2, ',', '.') . "<br>";
        echo "Comissão " . number_format($this->comissao, 2, ',', '.') . "%<br>";

    }
}

?>