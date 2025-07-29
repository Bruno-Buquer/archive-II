<?php
    declare(strict_types=1);
    function responder(int $codStatus, $dados = null):void {
        header("Content-Type: application/json; charset=utf-8");
        http_response_code($codStatus);
        die(json_encode($dados, JSON_UNESCAPED_UNICODE));
    }

    function getConexao():PDO {
        $host = "localhost";
        $db = "xablaucompany";
        $usu = "root";
        $senha = "";
        $charset = "utf8";

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $op = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ];

        $pdo = null;
        try {
            $pdo = new PDO($dsn, $usu, $senha, $op);
        } catch (PDOException $e) {
            responder(500, ["erro ao conectar com o BD. {$e->getMessage()}"]);
        }
        return $pdo;
    }
?>