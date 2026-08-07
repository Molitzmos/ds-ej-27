<?php
header("Content-Type: application/json");

require_once("modelo/persona.php");

$resp =[];

$p1 = new Persona();
$p1->Id = "1";
$p1->Nombre = "Juan";
$p1->Apellido = "Perez";
$p1->Edad = 30;

$p2 = new Persona();
$p2->Id = "2";
$p2->Nombre = "Maria";
$p2->Apellido = "Gomez";
$p2->Edad = 25;

$resp[] = $p1;
$resp[] = $p2;
echo json_encode([$resp]);