<?php

require_once("modelo/Circulo.php");
require_once("modelo/IFormaGeometrica.php");
require_once("modelo/Quadrado.php");
require_once("modelo/Retangulo.php");

$a=0;

while ($a != 1 && $a != 2 && $a != 3) {
    echo"1-Quadrado\n2-Retangulo\n3-Círculo\n";
    $a = readline(":");

    if ($a == 1) {

        $tamanho = readline("Qual o tamanho de cada lado:");

        $forma = new Quadrado();
        $forma->getArea($tamanho);
        echo $forma->getDesenho();
        echo "O Quadrado tem " . $forma->getLados() . " lados\n";

    }else if ($a == 2) {

        $forma = new Retangulo();

        echo $forma->getDesenho();
        
    }
}