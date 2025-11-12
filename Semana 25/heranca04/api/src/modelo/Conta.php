<?php
namespace cefet\banco\modelo;

class Conta{
  protected int $numero;
  protected string $nomeDoTitular;
  protected float $saldo = 0;

  public function __construct(int $numero, string $nomeDoTitular = ""){
    if($numero <= 0){
      echo "Número inválido para conta";
      die("Aplicação será encerrada");
    }
    $this->numero = $numero;
    if($nomeDoTitular !== "")
      $this->setTitular($nomeDoTitular);
  }

  public function getNumero():int {
    return $this->numero;
  }

  public function getSaldo():float {
    return $this->saldo;
  }

  public function getTitular():string {
    return $this->nomeDoTitular;
  }

  public function setTitular($nomeDoTitular):void {
    $this->nomeDoTitular = $nomeDoTitular;
  }

  public function atualiza(float $taxa):void {
    $this->saldo -= $taxa;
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
    echo "Titular: {$this->nomeDoTitular}<br/>";
    echo "Saldo: {$this->saldo}<br/>";
  }
}
;
?>