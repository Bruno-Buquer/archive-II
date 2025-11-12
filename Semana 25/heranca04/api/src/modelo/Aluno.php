<?php
namespace cefet\banco\modelo;

  class Aluno extends Pessoa {
    protected string $matricula;
    
    public function __construct(string $nome = "", string $matricula = "",string $cpf = "00000000000", string $telefone = "") {
      parent::__construct($nome, $cpf, $telefone);
      $this->setMatricula($matricula);
    }

    public function getMatricula():string {
      return $this->matricula;
    }

    public function setMatricula(string $matricula):void {
      if($matricula != "") {
        $this->matricula = $matricula;
      } else {
        die("matricula inválido. Aplicação encerrada.");
      }
    }
  }
?>