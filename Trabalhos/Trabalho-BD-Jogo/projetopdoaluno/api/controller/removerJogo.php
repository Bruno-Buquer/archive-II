<?php
    require_once('../model/funcoesJogo.php');

    $input = json_decode(file_get_contents('php://input'),true);
    if(!isset($input['id']) || $input['id'] === '') {
        responder(400, ['Alguma informação não foi enviada.']);
    }

    if($remover((int) $input['id']) > 0) 
        responder(204);
    else 
        responder(400, ['Nenhum registro foi alterado']);
?>