<?php
    declare(strict_types=1);
    require_once('autoload.php');

    use cefet\banco\modelo\Cliente;

    $cliente1 = new Cliente();
    $cliente1->setNome("João");
    $cliente1->setCpf("123.456.789-00");
    $cliente1->setEmail("joao@gmail.com");


    $cliente2 = new Cliente();
    $cliente2->setNome("Pedro");
    $cliente2->setCpf("123.456.789-01");
    $cliente2->setEmail("pedro@gmail.com");

    echo "<br/>";
    echo "Cliente 1:<br/>";
    $cliente1->exibeDados();

    echo "<br/>";
    
    echo "Cliente 2:<br/>";
    echo "Nome: {$cliente2->getNome()}<br/>";
    echo "CPF: {$cliente2->getCpf()}<br/>";
    echo "E-mail: {$cliente2->getEmail()}<br/>";

?>