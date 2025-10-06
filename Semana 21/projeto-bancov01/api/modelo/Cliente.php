<?php
  class Cliente {
    private string $nome;
    private string $cpf;
    private string $email;

    public function getNome():int {
      return $this->nome;
    }

    public function setNome(string $nome):void {
      if(strlen($nome)<3) {
        return; //early return
      }
      $this->nome = $nome;
    }

    private function validaCpf($cpf) {
      if(strlen($cpf)===14 && strpos)
    }

    public function getCpf():int {
      return $this->cpf;
    }

    public function setCpf(string $cpf):void {
      if($this->validaCpf($cpf)) {
        $this->cpf = $cpf;
      }
    }

    public function getEmail():int {
      return $this->email;
    }

    public function setEmail(string $email):void {
      if(strpos)
      $this->email = $email;
    }
  }
?>