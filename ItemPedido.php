<?php

require_once "Produto.php";

class ItemPedido
{
    private Produto $item;
    private int $quantidade;
    private float $valor;

    public function __construct(Produto $produto, int $quantidade)
    {
        $this->item = $produto;
        $this->quantidade = $quantidade;

        $this->valor = $produto->getValor() * $quantidade;
    }

    public function getItem(): Produto
    {
        return $this->item;
    }

    public function getQuantidade(): int
    {
        return $this->quantidade;
    }

    public function getValor(): float
    {
        return $this->valor;
    }

    public function imprimir(): void
    {
        echo "Produto: " . $this->item->getNome() . "<br>";
        echo "Quantidade: " . $this->quantidade . "<br>";
        echo "Valor: R$ " . number_format($this->valor, 2, ',', '.') . "<br>";
    }
}