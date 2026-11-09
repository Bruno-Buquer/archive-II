<?php
header('Content-Type: application/json; charset=utf-8');

$produtos = [];

$nome  = $_GET['nome'];
$preco = $_GET['preco'];

if ($nome === '') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'O nome não pode ser vazio.']);
    exit;
}

if (!is_numeric($preco) || (float)$preco <= 0) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'O preço deve ser um número maior que zero.']);
    exit;
}

$produtos[] = [
    'id'    => count($produtos) + 1,
    'nome'  => $nome,
    'preco' => (float)$preco
];

echo json_encode([
    'sucesso'  => true,
    'mensagem' => 'Produto cadastrado com sucesso!',
    'produto'  => end($produtos)
]);