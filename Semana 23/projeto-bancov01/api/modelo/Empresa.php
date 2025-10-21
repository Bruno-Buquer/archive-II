<?php
require_once __DIR__ . '/Funcionario.php';

  class Empresa{
    private string $nome;
    private string $cnpj;
    private array $empregados;

    public function __construct(string $nome = "", string $cnpj  = "") {
      if($nome != "" && $cnpj != "") {
        $this->setNome($nome);
        $this->setCnpj($cnpj);
      }
      $this->empregados = array();
    }

    private function validaNome($name):bool {
      if(strlen($name) >= 4) {
        return true;
      }
      return false;
    }

    private function validaCnpj(string $cnpj):bool {
      if(strlen($cnpj) === 18 && strpos($cnpj, ".") === 2 && strpos($cnpj, ".", 3) === 6 && strpos($cnpj, "/") === 10 && strpos($cnpj, "-") === 15){
        return true;
      }
      return false;
    }

    private function verificaArrayDeEmpregados(array $empregados):bool {
      foreach ($empregados as $e) {
        if(! $e instanceof Funcionario) 
          return false;
      }
      return true;
    }

    public function getNome():string {
      return $this->nome;
    }

    public function setNome(string $nome):void {
      if($this->validaNome($nome)) {
        $this->nome = $nome;
      } else {
        die("Nome inválido. Aplicação encerrada.");
      }
    }

    public function getCnpj():string {
      return $this->cnpj;
    }

    public function setCnpj(string $cnpj):void {
      if($this->validaCnpj($cnpj)) {
        $this->cnpj = $cnpj;
      } else {
        die("Cnpj inválido. Aplicação encerrada.");
      }
    }

    public function getEmpregados():array {
      return $this->empregados;
    }

    public function adicionaEmpregado(Funcionario $empregado):void {
      Array_push($this->empregados, $empregado);
    }

    public function adicionaVariosEmpregados(array $empregados):void {
      if($this->verificaArrayDeEmpregados($empregados)) {
        $this->empregados = array_merge($this->empregados, $empregados);
      } else {
        die("Empregos com tipos incorretos. Encerrando aplicação.");
      }
    }

    public function verificaEmpregadoNaEmpresa(Funcionario $empregado):void {//bool
      if(in_array($empregado, $this->empregados)) {
        echo "O empregado {$empregado->getNome()} faz parte da Empresa!<br/>";
        //return true;
      } else {
        echo "O {$empregado->getNome()} NÃO faz parte da Empresa '-'<br/>";
        //return false;
      }
    }

    public function removeEmpregado(Funcionario $empregado):void {
      unset($this->empregados[array_search($empregado, $this->empregados)]);
    } 

  }
?>