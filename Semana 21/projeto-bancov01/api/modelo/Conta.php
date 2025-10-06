<?php
  class Conta {
    private int $numero;
    private string $titular;
    private float $saldo = 0;

    public function getNumero():int {
      return $this->numero;
    }

    public function setNumero(int $numero):void {
      if(!$numero>0) return; //early return
      $this->numero = $numero;
    }

    public function getTitular():string {
      return $this->titular;
    }

    public function setTitular(string $titular):void {
      if(strlen($titular)<3) return; //early return
      $this->titular = $titular;
    }

    public function getSaldo():float {
      return $this->saldo;
    }

    public function sacar(float $valor):bool {
      if($valor <= 0 || $valor > $this->saldo) return false;
      $this->saldo -= $valor;
      return true;
    }

    public function depositar(float $valor):bool {
      if($valor <= 0) return false;
      $this->saldo += $valor;
      return true;
    }

    public function transferePara(Conta $contaDestino, float $valor):bool{
      if($this->sacar($valor)) return $contaDestino->depositar($valor);
      return false;
    }

    public function exibeDados():void{
      echo "Número: {$this->numero}</br>";
      echo "Titular: {$this->titular}</br>";
      echo "Saldo: {$this->saldo}</br>";
    }
  }
?>