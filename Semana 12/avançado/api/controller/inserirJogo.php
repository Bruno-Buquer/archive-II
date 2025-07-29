<?php
    require_once('../model/funcoesJogo.php');

    $input = json_decode(file_get_contents('php://input'),true);
    
    if(!isset($input['nome']) || !isset($input['genero']) || !isset($input['preco']) || !isset($input['plataforma'])) 
        responder(400, ['Alguma informação não foi enviada.']);
        
    if($inserir($input) > 0) 
        responder(201, ['Jogo inserido com sucesso']);
?>