<?php

class Produto
{
    private int $codigo;
    private string $nome;
    private float $valor;

    public function __construct(int $codigo, string $nome, float $valor)
    {
        $this->codigo = $codigo;
        $this->nome = $nome;
        $this->valor = $valor;
    }

    public function imprimir(): void
    {
        echo "Código: {$this->codigo}<br>";
        echo "Nome: {$this->nome}<br>";
        echo "Valor: R$ " . number_format($this->valor, 2, ',', '.') . "<br>";
    }

    public function getCodigo(): int
    {
        return $this->codigo;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getValor(): float
    {
        return $this->valor;
    }
}