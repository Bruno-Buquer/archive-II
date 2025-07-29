<?php
  require_once('../modelo/funcoesProdutoBD.php');
  header("Content-Type: application/json; charset=utf-8");

  $input = json_decode(file_get_contents('php://input'),true);
  if(!isset( $input['id']) || $input['id'] === '' ){
    http_response_code(400);
    die(json_encode( ["Alguma informação não foi passada corretamente"] ));
  }
  if($remover( (int) $input['id']) > 0) {
    http_response_code(204);
  } else {
    http_response_code(400);
    die( json_encode( ['O registro não foi deletado'] ));
  }
?>