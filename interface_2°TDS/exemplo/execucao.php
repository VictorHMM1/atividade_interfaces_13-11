<?php

require_once("modelo/IRadio.php");
require_once("modelo/RadioPortatil.php");
require_once("modelo/IRelogio.php");
require_once("modelo/RadioRelogio.php");
//require_once("modelo");

$radio = new RadioPortatil();
echo "Rádio está " . $radio->getStatus() . "\n";

$radio->ligar();
echo "Rádio está " . $radio->getStatus() . "\n";

$radioRelogio = new RadioRelogio();
$radioRelogio->ligar();
$radioRelogio->desligar();
echo $radioRelogio->mostrarHora();