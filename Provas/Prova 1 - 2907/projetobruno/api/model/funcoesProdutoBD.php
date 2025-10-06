<?php
    require_once('funcoesUtil.php');
    $pdo = getConexao();

    $listar = function () use ($pdo):array {
        try {
            $sql = <<<SQL
                SELECT id, descricao, preco_de_custo as precoDeCusto FROM produto
            SQL;
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $linhas;
        } catch (PDOException $e) {
            http_response_code(400);
            die( json_encode(["Deu ruim {$e->getMessage()}"]));
        }
    };

    $inserir = function (array $registro) use ($pdo):int {
        try {
            $sql = <<<SQL
                INSERT INTO produto(descricao, preco_de_custo) VALUES (:DESC, :PCUSTO)
            SQL;
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':DESC', $registro['descricao']);
            $stmt->bindParam(':PCUSTO', $registro['precoDeCusto']);
            $stmt->execute();
            return intval($pdo->lastInsertId());
        } catch (PDOException $e) {
            if($e->getCode() == '23000') {
                http_response_code(409);
            } else {
                http_response_code(400);
            }
            die( json_encode(["Deu ruim {$e->getMessage()}"]));
        }
    };
?>