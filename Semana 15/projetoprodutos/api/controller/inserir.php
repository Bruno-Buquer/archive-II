<?php
  require("../model/funcoesProdutoBD.php");
  header("Content-Type: application/json; charset=utf-8");
  $body = json_decode(file_get_contents('php://input'), true);

  if(empty($body['descricao']) || empty($body['precoDeCusto'])) {
    http_response_code(400);
    die(json_encode(['Vish, deu ruim. Não preencheu']));
  }

  if($inserir($body) > 0) {
    http_response_code(201);
    die(json_encode(['Boa, foi certinho']));
  }
?>