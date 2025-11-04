<?php
declare(strict_types=1);
require_once __DIR__ . '../../modelo/Funcionario.php';
require_once __DIR__ . '../../modelo/Gerente.php';
require_once __DIR__ . '../../modelo/Caixa.php';
require_once __DIR__ . '../../modelo/Tesoureiro.php';
require_once __DIR__ . '../../modelo/Diretor.php';

$funcionario1 = new Funcionario("Bruno");
$funcionario1->setNome("Bruno Buquer");
$funcionario1->setDepartamento("MatPat");
$funcionario1->setSalario(2000);

$gerente1 = new Gerente("Nilson", 123);
$gerente1->setDepartamento("admin");
$gerente1->setSalario(5000);

$gerente2 = new Gerente("Escalfoni", 124);
$gerente2->setSalario(5000);

$tesoureiro1 = new Tesoureiro("Heitor");
$tesoureiro1->setSalario(3000);

$caixa1 = new Caixa("Guimarães");
$caixa1->setNumeroDoGuich(8);
$caixa1->setSalario(2000);

$diretor1 = new Diretor("Helga",4002);
$diretor1->setSalario(120000);

echo "<hr/>Dados do funcionário 1:<br/><hr/>";
$funcionario1->exibeDados();
echo "Bonificação: R\${$funcionario1->getBonificacao()}<br/><br/>";

echo "<hr/>Dados do gerente 1:<br/><hr/>";
$gerente1->exibeDados();
echo "Bonificação: R\${$gerente1->getBonificacao()}<br/><br/>";

echo "<hr/>Dados do gerente 2:<br/><hr/>";
$gerente2->exibeDados();
echo "Bonificação: R\${$gerente2->getBonificacao()}<br/><br/>";

echo "<hr/>Dados do tesoureiro 1:<br/><hr/>";
$tesoureiro1->exibeDados();
echo "Bonificação: R\${$tesoureiro1->getBonificacao()}<br/><br/>";

echo "<hr/>Dados do caixa 1:<br/><hr/>";
$caixa1->exibeDados();
echo "Bonificação: R\${$caixa1->getBonificacao()}<br/><br/>";

echo "<hr/>Dados do diretor 1:<br/><hr/>";
$diretor1->exibeDados();
echo "Bonificação: R\${$diretor1->getBonificacao()}<br/><br/>";
?>