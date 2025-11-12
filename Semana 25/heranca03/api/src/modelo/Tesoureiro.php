<?php
namespace cefet\banco\modelo;

  class Tesoureiro extends Funcionario {
   public function __construct(string $nome, string $departamento = "NÃO DEFINIDO", float $salario = 1000.0) {
      parent::__construct($nome, $departamento, $salario);
    }

    public function getBonificacao():float {
      return $this->salario * 0.20;
    }
  }
?>