<?php
require_once __DIR__ . '/Data.php';

  class Funcionario{
    private string $nome;
    private string $cpf;
    private Data $dataNascimento;
    private string $departamento;
    private float $salario;
    private bool $ativo;
    private static int $qtdFuncionario = 0;
    private int $identificador;

    public function __construct(string $nome = "", string $cpf = "00000000000", string $departamento = "", float $salario = 0.0) {
      if($nome != "" && $departamento != "" && $salario != "") {
        $this->setNome($nome);
        $this->setNome($cpf);
        $this->setDepartamento($departamento);
        $this->setSalario($salario);
      }
      $this->dataNascimento = new Data();
      $this->ativo = true;
      self::$qtdFuncionario++;
      $this->identificador =  self::$qtdFuncionario;
    }

    public function __destruct() {
      echo "<br/>Uma classe Funcionario sendo destruída ... <br>";
    }

    public function getId():int {
      return $this->identificador;
    }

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

    public function getCpf():string {
      return $this->cpf;
    }

    public function setCpf(string $cpf):void {
      if($this->validaCpf($cpf)) {
        $this->cpf = $cpf;
      } else {
        die("Cpf inválido. Aplicação encerrada.");
      }
    }

    private function validaCpf(string $cpf):bool {
      if(strlen($cpf)==11) return true;
      return false;
    }
    public function getData():Data {
      return $this->dataNascimento;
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

    public function aumentaSalario(float $porcentagem):bool {
      if ($porcentagem > 0) {
        $this->salario *= (($porcentagem/100) + 1); 
        return true;
      }
      return false;
    }

    public function getAtivo():string {
      if($this->ativo) return "ativo";
      return "inativo";
    }

    public function demite():void {
      $this->ativo = false;
    }

    public function readmite():void {
      $this->ativo = true;
    }

    public function exibeDados():void {
      echo "Identificador: {$this->getId()}<br/>";
      echo "Nome: {$this->getNome()}<br/>";
      echo "Data de nascimento: {$this->getData()->getDataBR()}<br/>";
      echo "Departamento: {$this->getDepartamento()}<br/>";
      echo "Salario: R\${$this->getSalario()}<br/>";
      echo "Estado: O funcionario está {$this->getAtivo()}<br/>";
    }
  };
?>