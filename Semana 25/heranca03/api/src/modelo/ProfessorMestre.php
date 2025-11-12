<?php
namespace cefet\banco\modelo;

  class ProfessorMestre extends Professor {
    protected string $temaDaDissertação;
    
    public function __construct(string $nome = "", int $horasDeAulasMes, float $valorHoraAula, string $temaDaDissertação, string $cpf = "00000000000", string $telefone = "") {
      parent::__construct($nome, $horasDeAulasMes, $valorHoraAula, $cpf, $telefone);
      $this->setTemaDaDissertacao($temaDaDissertação);
    }

    public function getTemaDaDissertação():string {
      return $this->temaDaDissertação;
    }

    public function setTemaDaDissertacao(int $temaDaDissertação):void {
      $this->temaDaDissertação = $temaDaDissertação;
    }

    protected function calculaSalario():void {
      $this->salario = $this->horasDeAulasMes * ($this->valorHoraAula * 1.20);
    }
  }
?>