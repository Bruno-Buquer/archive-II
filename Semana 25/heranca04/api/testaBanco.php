<?php
declare(strict_types=1);

require_once('autoload.php');

use cefet\banco\modelo\Banco;
use cefet\banco\modelo\AtualizadorDeContas;
use cefet\banco\modelo\Conta;
use cefet\banco\modelo\ContaCorrente;
use cefet\banco\modelo\ContaPoupanca;

$banco = new Banco();

$atualizador = new AtualizadorDeContas(0.01);

$c = new Conta(240, "Bruno");
$c->deposita(1000);

$cc = new ContaCorrente(456, "Xablau");
$cc->deposita(2000);

$cp = new ContaPoupanca(789, "Escalfoni");
$cp->deposita(3000);

$banco->adiciona($c);
$banco->adiciona($cc);
$banco->adiciona($cp);

foreach ($banco->getContas() as $conta) {
    $atualizador->atualizaConta($conta);
}
?>