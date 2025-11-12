<?php
namespace cefet\banco\modelo;

  class Pessoa {
    protected string $nome;
    protected string $cpf;
    protected string $telefone;
    
    public function __construct(string $nome = "", string $cpf = "00000000000", string $telefone = "") {
      if($nome != "" && $cpf != "00000000000" && $telefone != "") {
        $this->setNome($nome);
        $this->setCpf($cpf);
        $this->setTelefone($telefone);
      }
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
      if(strlen($cpf) === 14 && strpos($cpf, ".") === 3 && strpos($cpf, ".", 4) === 7 && strpos($cpf, "-") === 11){
        return true;
      }
      return false;
    }

    public function getTelefone():string {
      return $this->telefone;
    }

    public function setTelefone(string $telefone):void {
      if($telefone != "") {
        $this->telefone = $telefone;
      } else {
        die("telefone inválido. Aplicação encerrada.");
      }
    }
  }
?>