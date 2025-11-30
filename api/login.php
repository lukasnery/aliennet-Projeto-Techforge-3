<?php
header("Content-Type: application/json; charset=utf-8");
session_start();
require_once "../classes/Usuario.php";

if(!isset($_POST['email'], $_POST['senha'])){
    echo json_encode(["success"=>false,"msg"=>"Campos obrigatórios"]);
    exit;
}

$usuarioObj = new Usuario("localhost","aliennet","root","");
$user = $usuarioObj->autenticar($_POST['email'], $_POST['senha']);

if($user){
    $_SESSION['usuario'] = $user['nome'];
    echo json_encode(["success"=>true]);
}else{
    echo json_encode(["success"=>false,"msg"=>"Usuário ou senha inválidos"]);
}

