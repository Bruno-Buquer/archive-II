<?php
namespace cefet\banco\modelo;

  class Funcionario {
    protected string $nome;
    protected string $departamento;
    protected float $salario;
    //Constructor ($nome)
    public function __construct(string $nome, string $departamento = "NÃO DEFINIDO", float $salario = 1000.0) {
      $this->setNome($nome);
      if(isset($departamento) && $departamento !== "")
        $this->setDepartamento($departamento);
      $this->setSalario($salario);
    }

    public function aumentaSalario(float $percentualDeAumento):void {
      if($percentualDeAumento > 0 && $percentualDeAumento <= 100)
        $this->salario += (($this->salario * $percentualDeAumento)/100);
    }

    public function getBonificacao():float {
      return $this->salario * 0.10;
    }

    public function exibeDados():void {
      echo "Nome: {$this->getNome()}<br/>";
      echo "Departamento: {$this->getDepartamento()}<br/>";
      echo "Salario: R\${$this->getSalario()}<br/>";
    }

    //Metódos Get e Set
    public function getNome():string {
      return $this->nome;
    }

    public function setNome(string $nome):void {
      if($nome != "") {
        $this->nome = $nome;
      } else {
        die("Nome inválido. Aplicação encerrada.");
      }
    }

    public function getDepartamento():string {
      return $this->departamento;
    }

    public function setDepartamento(string $departamento):void {
      if($departamento != "") {
        $this->departamento = $departamento;
      } else {
        die("Departamento inválido. Aplicação encerrada.");
      }
    }

    public function getSalario():float {
      return $this->salario;
    }

    public function setSalario(float $salario):void {
      if($salario >= 0) {
        $this->salario = $salario;
      } else {
        die("Salario inválido. Aplicação encerrada.");
      }
    }
  }
?>