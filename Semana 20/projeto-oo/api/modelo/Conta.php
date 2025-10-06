<?php
  class Conta {
    public int $numero;
    public string $titular;
    public float $saldo = 0;

    function sacar(float $valor):bool {
      if($valor <= 0 || $valor > $this->saldo) return false;
      $this->saldo -= $valor;
      return true;
    }

    function depositar(float $valor):bool {
      if($valor <= 0) return false;
      $this->saldo += $valor;
      return true;
    }

    function transferePara(Conta $contaDestino, float $valor):bool{
      if($this->sacar($valor)) return $contaDestino->depositar($valor);
      return false;
    }
  }
?>