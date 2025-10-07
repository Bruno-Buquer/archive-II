<?php
require_once __DIR__ . '/Cliente.php';

class Conta{
  private int $numero;
  private Cliente $titular;
  private float $saldo = 0;

  public function __construct(int $numero){
    if($numero <= 0){
      echo "Número inválido para conta";
      die("Aplicação será encerrada");
    }
    $this->titular = new Cliente();
    $this->numero = $numero;
  }

  public function getNumero():int {
    return $this->numero;
  }

  public function getTitular():Cliente {
    return $this->titular;
  }

  public function getSaldo():float {
    return $this->saldo;
  }

  public function saca(float $valor):bool {
    if ($valor <= 0 || $valor > $this->saldo)
      return false;
    $this->saldo -= $valor;
    return true;
  }

  public function deposita(float $valor):bool {
    if ($valor <= 0)
      return false;
    $this->saldo += $valor;
    return true;
  }

  public function transferePara(Conta $contaDestino, float $valor):bool {
    if ($this->saca($valor))
      return $contaDestino->deposita($valor);
    return false;
  }

  public function exibeDados():void {
    echo "Número: {$this->numero}<br/>";
    echo "Dados do Titular:<br/>";
    echo "{$this->titular->exibeDados()}";
    echo "Saldo: {$this->saldo}<br/>";
  }
}
;
?>