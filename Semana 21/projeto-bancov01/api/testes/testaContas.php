<?php
declare(strict_types=1);

require_once __DIR__ . '../../modelo/Conta.php';

$conta1 = new Conta(240);
$conta1->getTitular()->setNome("Bruno");
$conta1->getTitular()->setCpf("123.456.789-00");
$conta1->getTitular()->setEmail("bruno@gmail.com");
$conta1->deposita(3000);

$conta2 = new Conta(456);
$conta2->getTitular()->setNome("Xablau");
$conta2->getTitular()->setCpf("321.246.129-12");
$conta2->getTitular()->setEmail("xablau@gmail.com");
$conta2->deposita(4000);


$conta3 = new Conta(789);
$conta3->getTitular()->setNome("Guimarães");
$conta3->getTitular()->setCpf("265.878.260-83");
$conta3->getTitular()->setEmail("guimaraes@gmail.com");
$conta3->deposita(2500);

if (!$conta1->saca(3001))
  echo "Saldo insuficiente. Saldo atual: R\${$conta1->getSaldo()}<br/>";
else
  echo "Saque efetuado com sucesso!<br/>";

$conta1->transferePara($conta3, 1500);

//$conta1->saldo = 8000;//não compila!

echo "Conta 1:<br/>";
$conta1->exibeDados();
echo "<br/>";
echo "Conta 2:<br/>";
echo "Número: {$conta2->getNumero()}<br/>";
echo "Titular: {$conta2->getTitular()->exibeDados()}<br/>";
echo "Saldo: {$conta2->getSaldo()}<br/>";
echo "<br/>";
echo "Conta 3:<br/>";
echo "Número: {$conta3->getNumero()}<br/>";
echo "Titular:<br/>";
echo "Nome: {$conta3->getTitular()->getNome()}<br/>";
echo "CPF: {$conta3->getTitular()->getCpf()}<br/>";
echo "E-mail: {$conta3->getTitular()->getEmail()}<br/>";
echo "Saldo: {$conta3->getSaldo()}<br/>";
echo "<br/>";
?>