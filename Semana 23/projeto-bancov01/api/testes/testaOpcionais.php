<?php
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

  $porta1->abre();
  $porta2->fecha();
  $porta1->pinta("Verde");

  echo "<h3>Portas</h3>";
  $porta1->exibeDados();
  $porta2->exibeDados();

  // Casa
  $casa = new Casa("Branca", $pessoa);
  $casa->setPortas($porta1, $porta2);
  $casa->pinta("Amarela");

  $porta2->abre(); // abre a segunda porta
  $casa->exibeDados();
?>