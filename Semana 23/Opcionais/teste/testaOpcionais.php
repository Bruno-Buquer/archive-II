<?php
  declare(strict_types=1);
  require_once __DIR__ . '../../modelo/Opcionais.php';

  // Pessoa
  $pessoa = new Pessoa("Bruno", 18);
  $pessoa->exibeDados();

  $pessoa->fazAniversario();
  $pessoa->fazAniversario();
  echo "Após dois aniversários:<br/>";
  $pessoa->exibeDados();

  // Porta
  $porta1 = new Porta("Branca", 0.9, 2.1);
  $porta2 = new Porta("Azul", 0.8, 2.0);
  $porta3 = new Porta("Vermelha", 2.1, 5.0);

  $porta1->abre();
  $porta2->fecha();
  $porta3->abre(); // abre a segunda porta
  $porta1->pinta("Verde");

  echo "<h3>Portas</h3>";
  $porta1->exibeDados();
  $porta2->exibeDados();
  $porta3->exibeDados();

  // Casa
  $casa = new Casa("Branca", $pessoa);
  //$casa->setPortas($porta1, $porta2);
  $casa->pinta("Amarela");
  $casa->adicionaPorta($porta1);
  $casa->adicionaPorta($porta2);
  $casa->adicionaPorta($porta3);
  
  $casa->exibeDados();
?>