<?php
    require_once('../model/funcoesJogo.php');

    $input = $_GET;
    if(!isset($input['id']) || $input['id'] === '') {
        responder(400, ['Alguma informação não foi enviada.']);
    }

    $registro = $obter( (int) $input['id']);
    responder(200, $registro);
?>