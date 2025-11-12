<?php
namespace cefet\banco\modelo;

  class Gerente extends Funcionario {
    protected int $senha;

    public function __construct(string $nome, int $senha, string $departamento = "NÃO DEFINIDO", float $salario = 1000.0) {
      parent::__construct($nome, $departamento, $salario);
      $this->setSenha($senha);
    }

    public function autentica(int $senhaExterna):bool {
      return ($this->senha === $senhaExterna);
    }

    public function getBonificacao():float {
      return $this->salario * 0.30;
    }

    //Metódos Get e Set
    public function getSenha():int {
      return $this->senha;
    }

    public function setSenha(int $senha):void {
      if($senha != "") {
        $this->senha = $senha;
      } else {
        die("Senha inválido. Aplicação encerrada.");
      }
    }

  }
?>