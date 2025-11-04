<?php
declare(strict_types=1);

require_once __DIR__ . '../../modelo/Conta.php';
require_once __DIR__ . '../../modelo/ContaCorrente.php';
require_once __DIR__ . '../../modelo/ContaPoupanca.php';

$conta1 = new Conta(240, "Bruno");
$conta1->setTitular("Bruno Buquer");
$conta1->deposita(1000);

$conta2 = new ContaCorrente(456);
$conta2->setTitular("Xablau");
$conta2->deposita(1000);

$conta3 = new ContaPoupanca(789, "Escalfoni");
$conta3->deposita(1000);

echo "<hr/>SALDO DAS CONTAS ANTES DE ATUALIZAR:<h4/>";
echo "Conta 1 = {$conta1->getSaldo()}<br/>";
echo "Conta Corrente = {$conta2->getSaldo()}<br/>";
echo "Conta Poupança = {$conta3->getSaldo()}<br/>";

$conta1->atualiza(0.01);
$conta2->atualiza(0.01);
$conta3->atualiza(0.01);

echo "<hr/>SALDO DAS CONTAS DEPOIS DE ATUALIZAR:<h4/>";
echo "Conta 1 = {$conta1->getSaldo()}<br/>";
echo "Conta Corrente = {$conta2->getSaldo()}<br/>";
echo "Conta Poupança = {$conta3->getSaldo()}<br/>";
?>