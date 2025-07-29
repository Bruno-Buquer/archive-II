<?php
    require_once('funcoesUtil.php');
    $pdo = getConexao();

    $listar = function() use ($pdo):array{
        $linhas = [];
        try {
            $sql = "SELECT id, nome, genero, preco, plataforma FROM jogo";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $linhas = $stmt->fetchAll();
        }catch (PDOException $e) {
            responder(400, ["erro ao obter registros. {$e->getMessage()}"]);
        }
        return $linhas;
    };

    $inserir = function(array $input) use ($pdo):int {
        try {
            $sql = "INSERT INTO jogo(nome, genero, preco, plataforma) VALUES (:NOME, :GENERO, :PRECO, :PLATAFORMA)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':NOME', $input['nome']);
            $stmt->bindParam(':GENERO', $input['genero']);
            $stmt->bindParam(':PRECO', $input['preco']);
            $stmt->bindParam(':PLATAFORMA', $input['plataforma']);
            $stmt->execute();
            return intval($pdo->lastInsertId());
        } catch (PDOException $e) {
            if($e->GetCode() === '23000')
                responder(409, ["Registro já existe. {$e->getMessage()}"]);
            responder(400, ["Erro ao obter o registro. {$e->getMessage()}"]);
        }
        return 0;
    };

    $obter = function(int $id) use ($pdo):array{
        $linhas = [];
        try {
            $sql = "SELECT id, nome, genero, preco, plataforma FROM jogo WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(1, $id);
            $stmt->execute();
            $linhas = $stmt->fetch();
        }catch (PDOException $e) {
            responder(400, ["erro ao obter registros. {$e->getMessage()}"]);
        }
        return $linhas;
    };

    $alterar = function(array $input) use ($pdo):int{
        try{
            $sql = "UPDATE jogo SET nome = :NOME, genero = :GENERO, preco = :PRECO, plataforma = :PLATAFORMA WHERE id = :ID";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':NOME', $input['nome']);
            $stmt->bindParam(':GENERO', $input['genero']);
            $stmt->bindParam(':PRECO', $input['preco']);
            $stmt->bindParam(':PLATAFORMA', $input['plataforma']);
            $stmt->bindParam(':ID', $input['id']);
            $stmt->execute();
            return $stmt->rowCount();
        }catch(PDOException $e){
            if($e->getCode() === '23000')
                responder(409, ["Registro já existe. {$e->getMessage()}"]);
            responder(400, ["Erro ao alterar registro. {$e->getMessage()}"]);
        }
        return 0;
    };

    $remover = function(int $id) use ($pdo):int{
        try{
            $sql = "DELETE FROM jogo WHERE id = :ID";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':ID', $id);
            $stmt->execute();
            return $stmt->rowCount();
        }catch(PDOException $e){
            responder(400, ["Erro ao remover registro. {$e->getMessage()}"]);
        }
        return 0;
    };
?>