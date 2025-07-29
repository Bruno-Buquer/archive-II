<?php
    require_once('../model/funcoesJogo.php');

    $input = json_decode(file_get_contents('php://input'),true);
    
    if(!isset($input['nome']) || !isset($input['genero']) || !isset($input['preco']) || !isset($input['plataforma']) || !isset($input['id']) || $input['id'] === '') 
        responder(400, ['Alguma informação não foi enviada.']);

    if($alterar($input) > 0) 
        responder(200, ['Registro alterado com sucesso']);
    else 
        responder(400, ['Nenhum registro foi alterado']);
?>