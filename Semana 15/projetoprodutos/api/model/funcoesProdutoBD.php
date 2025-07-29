<?php
  require("funcoesUtil.php");
  $pdo = getConexao();

  $listar = function () use ($pdo):array {
      $linhas = [];
      try {
        $sql = <<<XABLAU
          SELECT id, descricao, preco_de_custo as precoDeCusto FROM produto
        XABLAU;

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (PDOException $e) {
        http_response_code(400);
        die(json_encode(["Erro ao obter registros. {$e->getMessage()}"]));
      }
      return $linhas;
  };

  $inserir = function (array $registro) use ($pdo):int {
      try {
        $sql = <<<XABLAU
          INSERT INTO produto(descricao, preco_de_custo) VALUES(:DESC, :PCUSTO)
        XABLAU;
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':DESC', $registro['descricao']);
        $stmt->bindParam(':PCUSTO', $registro['precoDeCusto']);
        $stmt->execute();
        return intval($pdo->lastInsertId());
      } catch (PDOException $e) {
        http_response_code(400);
        die(json_encode(["Erro ao obter registros. {$e->getMessage()}"]));
      }
  };
?>