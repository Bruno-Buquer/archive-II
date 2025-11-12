<?php
namespace cefet\banco\modelo;

  class Professor extends Pessoa {
    protected int $horasDeAulasMes = 0;
    protected float $valorHoraAula = 0.0;
    protected float $salario = 0;
    
    public function __construct(string $nome = "", int $horasDeAulasMes, float $valorHoraAula, string $cpf = "00000000000", string $telefone = "") {
      parent::__construct($nome, $cpf, $telefone);
      $this->setHoraAulaMes($horasDeAulasMes);
      $this->setValorHoraAula($valorHoraAula);
    }

    public function getHoraAulaMes():int {
      return $this->horasDeAulasMes;
    }

    public function setHoraAulaMes(int $horasDeAulasMes):void {
      $this->horasDeAulasMes = $horasDeAulasMes;
      $this->calculaSalario();
    }

    public function getValorHoraAula():float {
      return $this->valorHoraAula;
    }

    public function setValorHoraAula(float $valorHoraAula):void {
      $this->valorHoraAula = $valorHoraAula;
      $this->calculaSalario();
    }

    protected function calculaSalario():void {
      $this->salario = $this->horasDeAulasMes * $this->valorHoraAula;
    }
  }
?>