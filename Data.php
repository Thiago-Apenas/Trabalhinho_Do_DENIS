<?php

class Data
{
    private int $dia;
    private int $mes;
    private int $ano;

    public function __construct(int $dia, int $mes, int $ano)
    {
        $this->dia = $dia;
        $this->mes = $mes;
        $this->ano = $ano;
    }

    public function toString(): string
    {
        return $this->dia . "/" . $this->mes . "/" . $this->ano;
    }

    public function imprimirData(): void
    {
        echo $this->toString();
    }
}