<?php
  require_once('../modelo/funcoesProdutoBD.php');
  header("Content-Type: application/json; charset=utf-8");

  $input = json_decode(file_get_contents('php://input'),true);
  if(!isset( $input['descricao']) || !isset( $input['precoDeCusto'])){
    http_response_code(400);
    die(json_encode( ["Alguma informação não foi passada corretamente"] ));
  }
  if($inserir($input) > 0) {
    http_response_code(201);
    die( json_encode( ['Registro inserido com sucesso'] ));
  } else {
    http_response_code(400);
    die( json_encode( ['O registro não foi registrado'] ));
  }
?>