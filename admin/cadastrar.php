<?php
require_once "../classes/Plano.php";
$plano = new Plano("localhost", "aliennet", "root", "");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    if ($plano->cadastrar($titulo, $descricao)) {
        echo "<p style='color:green'>Plano cadastrado com sucesso!</p>";
    } else {
        echo "<p style='color:red'>Erro ao cadastrar plano.</p>";
    }
}
?>

<h2>Cadastrar Novo Plano</h2>
<form method="POST">
    <input type="text" name="titulo" placeholder="Título do Plano" required><br><br>
    <textarea name="descricao" placeholder="Descrição do Plano" required></textarea><br><br>
    <button type="submit">Cadastrar</button>
</form>
