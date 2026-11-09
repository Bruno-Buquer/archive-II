<?php
header('Content-Type: application/json; charset=utf-8');

$produtos = [
    ['id' => 1, 'nome' => 'Mouse',   'preco' => 39.90],
    ['id' => 2, 'nome' => 'Teclado', 'preco' => 89.90],
    ['id' => 3, 'nome' => 'Monitor', 'preco' => 599.00],
];

echo json_encode($produtos);