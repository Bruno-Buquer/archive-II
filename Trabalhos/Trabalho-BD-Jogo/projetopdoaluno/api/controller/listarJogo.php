<?php
    require_once('../model/funcoesJogo.php');

    $registros = $listar();
    responder(200, $registros);
?>