<?php
require_once "Plano.php";

$plano = new Plano("localhost", "aliennet", "root", ""); 
header("Content-Type: application/json; charset=utf-8");
echo json_encode($plano->listar());
?>
