<?php
declare(strict_types=1);
require_once('autoload.php');

use cefet\banco\modelo\GerenciadorDeBonificacoes;
use cefet\banco\modelo\Gerente;
use cefet\banco\modelo\Funcionario;
use cefet\banco\modelo\Tesoureiro;
use cefet\banco\modelo\Diretor;

$gerenciador = new GerenciadorDeBonificacoes();

$funcionario1 = new Funcionario("Bruno");
$funcionario1->setSalario(2000);

$gerente1 = new Gerente("Nilson", 123);
$gerente1->setSalario(5000);

$gerente2 = new Gerente("Escalfoni", 124);
$gerente2->setSalario(5000);

$tesoureiro1 = new Tesoureiro("Heitor");
$tesoureiro1->setSalario(3000);

$diretor1 = new Diretor("Guimarães", 123);
$diretor1->setSalario(10000);

//$gerenciador->somaBonificacao($funcionario1);
$gerenciador->somaBonificacao($gerente1);
$gerenciador->somaBonificacao($gerente2);
//$gerenciador->somaBonificacao($tesoureiro1);
$gerenciador->somaBonificacao($diretor1);
echo "Total em Bonificações: R\${$gerenciador->getTotalEmBonificacoes()}<br/>"
?>