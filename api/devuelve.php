<?php

require_once __DIR__ . "/../libservidorphp/recibeJson.php";
require_once __DIR__ . "/../libservidorphp/devuelveJson.php";

$json = recibeJson();
$saludo = $json->saludo;
$nombre = $json->nombre;
$dato = $json->dato;
$texto = $json->texto;
$coche = $json->coche;
$auto = $json->auto;
$resultado = "{$saludo} {$nombre}.
                {$dato}, {$texto}.
                {$coche}, {$auto}";
devuelveJson($resultado);
