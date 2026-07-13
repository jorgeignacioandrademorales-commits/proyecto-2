<?php

/**
 * Lee el JSON del request y lo devuelve como un objeto.
 * @return object El objeto JSON recibido.
 */
function recibeJson()
{
 $json = file_get_contents("php://input");
 return json_decode($json);
}
