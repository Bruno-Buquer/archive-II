<?php
namespace cefet\banco\modelo;

  class AtualizadorDeContas {
    private float $taxaDeAtualização;
    private float $saldoTotalDasContasAtualizadas = 0.0;

    public function __construct(float $taxaDeAtualização) {
      $this->taxaDeAtualização = $taxaDeAtualização;
    }

    public function atualizaConta(Conta $c):void {
      echo "<hr/>Saldo antes de atualizar: R\${$c->getSaldo()}<br/>";
      echo "Atualizando a conta nº: {$c->getNumero()}... <br/>";
      $c->atualiza($this->taxaDeAtualização);
      echo "Saldo depois de atualizar: R\${$c->getSaldo()}<br/>";
      //Acumulando o saldo atualizado
      $this->saldoTotalDasContasAtualizadas += $c->getSaldo();
    }

    public function getSaldoTotalDasContasAtualizadas():float {
      return $this->saldoTotalDasContasAtualizadas;
    }
  }
?>