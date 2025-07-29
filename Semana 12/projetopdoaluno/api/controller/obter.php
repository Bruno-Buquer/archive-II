<?php
  require_once('../modelo/funcoesProdutoBD.php');
  header("Content-Type: application/json; charset=utf-8");

  $input = $_GET;
  if(!isset( $input['id']) || $input['id'] === '' ){
    http_response_code(400);
    die(json_encode( ["Alguma informação não foi passada corretamente"] ));
  }
  $registro = $obter((int) $input['id']);

  http_response_code(200);
  die(json_encode($registro));
?>