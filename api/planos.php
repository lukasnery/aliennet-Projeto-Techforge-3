<?php
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/../classes/Plano.php";

$planoObj = new Plano("localhost","aliennet","root","");
$planos = $planoObj->listar();
echo json_encode($planos);
