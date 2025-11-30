<?php
require_once __DIR__ . "/classes/Plano.php";

$planoObj = new Plano("localhost","aliennet","root","");

if(!isset($_GET['id'])){
    die("Plano não encontrado.");
}

$id = intval($_GET['id']);
$plano = $planoObj->buscarPorId($id);

if(!$plano){
    die("Plano não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($plano['titulo']) ?> - AlienNet</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">
<style>
body {
    background-color: #121212; /* fundo escuro */
    color: #333; /* texto fora do card */
    font-family: 'Orbitron', sans-serif;
}
.container {
    margin-top: 50px;
}
.card {
    background-color: #f8f9fa; /* card claro */
    color: #212529; /* texto escuro dentro do card */
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.5);
}
.card img {
    width: 100%;
    max-height: 250px;
    object-fit: contain;
    display: block;
    margin: 0 auto 1rem auto;
}
.card-body h3 {
    color: #2c9bff;
}
.btn-back {
    margin-top: 20px;
    width: 100%;
}
ul {
    padding-left: 1.2rem;
}
</style>
</head>
<body>
<div class="container">
    <div class="card">
        <?php if(!empty($plano['imagem'])): ?>
        <img src="<?= htmlspecialchars($plano['imagem']) ?>" alt="<?= htmlspecialchars($plano['titulo']) ?>">
        <?php endif; ?>
        <div class="card-body">
            <h3><?= htmlspecialchars($plano['titulo']) ?></h3>
            <p><?= nl2br(htmlspecialchars($plano['descricao_completa'])) ?></p>
            <p><strong>Valor: R$ <?= number_format($plano['valor'], 2, ',', '.') ?></strong></p>

            <?php if(!empty($plano['beneficios'])): ?>
            <h5>Benefícios:</h5>
            <ul>
                <?php foreach(explode(';', $plano['beneficios']) as $item): ?>
                    <li><?= htmlspecialchars($item) ?></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <a href="produtos.php" class="btn btn-primary btn-back">Voltar para os Planos</a>
        </div>
    </div>
</div>
</body>
</html>
