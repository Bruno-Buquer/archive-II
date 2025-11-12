<?php
namespace cefet\banco\modelo;

  class Caixa extends Funcionario {
    protected int $numeroDoGuich;

    public function __construct(string $nome, int $numeroDoGuich = 0, string $departamento = "NÃO DEFINIDO", float $salario = 1000.0) {
      parent::__construct($nome, $departamento, $salario);
      $this->setNumeroDoGuich($numeroDoGuich);
    }

    public function getBonificacao():float {
      return $this->salario * 0.15;
    }

    //Metódos Get e Set
    public function getNumeroDoGuich():int {
      return $this->numeroDoGuich;
    }

    public function setNumeroDoGuich(int $numeroDoGuich):void {
      if($numeroDoGuich != "") {
        $this->numeroDoGuich = $numeroDoGuich;
      } else {
        die("Guich inválido. Aplicação encerrada.");
      }
    }
    
  }
?>