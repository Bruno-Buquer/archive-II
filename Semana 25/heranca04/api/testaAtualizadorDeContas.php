<?php
declare(strict_types=1);

require_once('autoload.php');

use cefet\banco\modelo\AtualizadorDeContas;
use cefet\banco\modelo\Conta;
use cefet\banco\modelo\ContaCorrente;
use cefet\banco\modelo\ContaPoupanca;

$atualizador = new AtualizadorDeContas(0.01);

$c = new Conta(240, "Bruno");
$c->deposita(1000);

$cc = new ContaCorrente(456, "Xablau");
$cc->deposita(2000);

$cp = new ContaPoupanca(789, "Escalfoni");
$cp->deposita(3000);

$atualizador->atualizaConta($c);
$atualizador->atualizaConta($cc);
$atualizador->atualizaConta($cp);

echo "Saldo total das contas atualizadas: R\${$atualizador->getSaldoTotalDasContasAtualizadas()}";
?>