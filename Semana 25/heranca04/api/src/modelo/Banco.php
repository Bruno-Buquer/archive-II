<?php
namespace cefet\banco\modelo;

class Banco {
    private $contas = [];

    public function adiciona(Conta $c):void {
        $this->contas[] = $c;
    }

    public function getConta(int $posicao):Conta {
        return $this->contas[$posicao];
    }

    public function getTotalDeContas():int {
        return count($this->contas);
    }

    public function getContas() {
        return $this->contas;
    }
}
?>