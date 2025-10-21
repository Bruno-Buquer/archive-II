<?php
declare(strict_types=1);
require_once __DIR__ . '../../modelo/Funcionario.php';
require_once __DIR__ . '../../modelo/Empresa.php';

$funcionario1 = new Funcionario("Bruno", "Material e Patrimonio", 20283.85);
$funcionario1->getData()->setDia("22");
$funcionario1->getData()->setMes("09");
$funcionario1->getData()->setAno("2007");

$funcionario2 = new Funcionario("Joaquim", "Supers-heróis", 100);
$funcionario2->getData()->setDia("10");
$funcionario2->getData()->setMes("05");
$funcionario2->getData()->setAno("2007");

$funcionario3 = new Funcionario("João Pedro", "GMA", 999.90);
$funcionario3->getData()->setDia("21");
$funcionario3->getData()->setMes("07");
$funcionario3->getData()->setAno("2007");

$funcionario4 = new Funcionario("Rutger", "Vagabundo", 0);
$funcionario4->getData()->setDia("01");
$funcionario4->getData()->setMes("01");
$funcionario4->getData()->setAno("0001");

$funcionario1->aumentaSalario(30);
$funcionario2->demite();
$funcionario3->aumentaSalario(10);

$novosEmpregados = array($funcionario2, $funcionario3);

$empresa = new Empresa("XablauCompany", "34.121.338/0001-13");
$empresa->adicionaEmpregado($funcionario1);
$empresa->adicionaVariosEmpregados($novosEmpregados);

foreach($empresa->getEmpregados() as $funcionario) {
    $funcionario->exibeDados();
    echo "<br/><br/>";
}

$empresa->verificaEmpregadoNaEmpresa($funcionario4);
$empresa->removeEmpregado($funcionario2);

foreach($empresa->getEmpregados() as $funcionario) {
    $funcionario->exibeDados();
    echo "<br/><br/>";
}
?>