<?php
namespace cefet\banco\modelo;

  class Cliente{
    private string $nome;
    private string $cpf;
    private string $email;

    public function __construct(string $nome = "") {
      if($nome != "")
        $this->setNome($nome);
    }

    public function __destruct() {
      echo "Uma classe Cliente sendo destruída ... <br>";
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

    public function getEmail():string {
      return $this->email;
    }

    public function setEmail(string $email): void{
      if($this->validaEmail($email)) {
        $this->email = $email;
      } else {
        die("E-mail inválido. Aplicação encerrada.");
      }
    }

    private function validaNome(string $nome):bool {
      if (strlen(($nome)) >= 3)
        return true;
      return false;
    }

    private function validaEmail(string $email): bool{
      if(strpos($email, ".") && strpos($email, "@")){
        return true;
      }
      return false;
    }

    private function validaCpf(string $cpf):bool {
      if(strlen($cpf) === 14 && strpos($cpf, ".") === 3 && strpos($cpf, ".", 4) === 7 && strpos($cpf, "-") === 11){
        return true;
      }
      return false;
    }
    
    public function exibeDados(): void{
      echo "Nome: {$this->getNome()}<br/>";
      echo "CPF: {$this->getCpf()}<br/>";
      echo "E-mail: {$this->getEmail()}<br/>";
    }

    
  };
?>