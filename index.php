<?php

require_once "Produto.php";
require_once "ItemPedido.php";
require_once "Pedido.php";
require_once "Cliente.php";
require_once "Vendedor.php";
require_once "Data.php";

$produto1 = new Produto(1, "Mouse", 50.00);
$produto2 = new Produto(2, "Teclado", 120.00);

$cliente = new Cliente(
    "Leonardo",
    "123.456.789-00",
    "M",
    10,
    8,
    2005
);

$vendedor = new Vendedor(
    "Samuel",
    "987.654.321-00",
    "M",
    new Data(10, 8, 2026),
    2000.00,
    5.0
);

$pedido = new Pedido($cliente, $vendedor);

$pedido->adicionarItem($produto1, 2, 50.00);
$pedido->adicionarItem($produto2, 1, 120.00);

$pedido->imprimirPedidoCompleto();