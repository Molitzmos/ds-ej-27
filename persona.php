<?php
header("Content-Type: application/json");

require_once("modelo/persona.php");

$resp =[];

$p = new Persona();
$p->Id = $_GET["Id"];
$p->Nombre = "Juan";
$p->Apellido = "Perez";
$p->Edad = 30;

$resp[] = $p;
echo json_encode([$resp]);