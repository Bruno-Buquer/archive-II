<?php
declare(strict_types=1);
require_once __DIR__ . '../../modelo/Funcionario.php';

$funcionario1 = new Funcionario("Bruno", "05178876067", "Material e Patrimonio", 20283.85);
$funcionario1->getData()->setDia("22");
$funcionario1->getData()->setMes("09");
$funcionario1->getData()->setAno("2007");

$funcionario2 = new Funcionario("Joaquim", "10571028063", "Supers-heróis", 100);
$funcionario2->getData()->setDia("10");
$funcionario2->getData()->setMes("05");
$funcionario2->getData()->setAno("2007");

$funcionario1->aumentaSalario(30);
$funcionario2->demite();

$funcionario1->exibeDados();
$funcionario2->exibeDados()
?>