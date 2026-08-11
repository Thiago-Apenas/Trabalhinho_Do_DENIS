<?php

require_once "itemPedido.php";
require_once "Produto.php";
require_once "Cliente.php";
require_once "Vendedor.php";

class Pedido
{
    private DateTime $data;
    private array $listaItens;
    private Cliente $cliente;
    private Vendedor $vendedor;
    private float $valorTotal;

    public function __construct(
        Cliente $cliente,
        Vendedor $vendedor
    ) {
        $this->data = new DateTime();
        $this->listaItens = [];
        $this->cliente = $cliente;
        $this->vendedor = $vendedor;
        $this->valorTotal = 0;
    }

    public function adicionarItem(
        Produto $item,
        int $quantidade,
        float $valor
    ): void {

        $itemPedido = new ItemPedido($item, $quantidade);

        $this->listaItens[] = $itemPedido;

        $this->calcularValorTotal();
    }

    private function calcularValorTotal(): float
    {
        $total = 0;

        foreach ($this->listaItens as $item) {
            $total += $item->getValor();
        }

        $this->valorTotal = $total;

        return $this->valorTotal;
    }

    private function adicionarComissao(): float
    {
        // A comissão é calculada pelo vendedor
        return $this->valorTotal * ($this->vendedor->getComissao() / 100);
    }

    public function fecharPedido(): void
    {
        $this->calcularValorTotal();

        echo "Pedido fechado!<br>";
        echo "Valor total: R$ "
            . number_format($this->valorTotal, 2, ',', '.')
            . "<br>";
    }

    public function imprimirPedidoCompleto(): void
    {
        echo "<h2>PEDIDO</h2>";

        echo "Data: " . $this->data->format('d/m/Y H:i') . "<br>";

        echo "<h3>Itens:</h3>";

        foreach ($this->listaItens as $item) {
            $item->imprimir();
            echo "<hr>";
        }

        $this->calcularValorTotal();

        echo "<strong>Valor total: R$ "
            . number_format($this->valorTotal, 2, ',', '.')
            . "</strong><br>";

        echo "Comissão: R$ "
            . number_format($this->adicionarComissao(), 2, ',', '.')
            . "<br>";
    }

    public function getValorTotal(): float
    {
        return $this->valorTotal;
    }

    public function getListaItens(): array
    {
        return $this->listaItens;
    }

    public function getCliente(): Cliente
    {
        return $this->cliente;
    }

    public function getVendedor(): Vendedor
    {
        return $this->vendedor;
    }

    public function getData(): DateTime
    {
        return $this->data;
    }
}