<?php require_once __DIR__ . "/classes/Plano.php"; 
$planoObj = new Plano("localhost","aliennet","root","");
$planos = $planoObj->listar();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produtos - AlienNet</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
.card { transition: transform .3s; }
.card:hover { transform: translateY(-5px); }
</style>
</head>
<body>
<?php require_once 'navbar.php'; ?>

<section class="container my-5">
  <h2 class="mb-4 text-center">Planos AlienNet</h2>
  <div class="row g-4">
    <?php foreach($planos as $plano): ?>
    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <?php if(!empty($plano['imagem'])): ?>
        <img src="<?= $plano['imagem'] ?>" class="card-img-top" alt="<?= $plano['titulo'] ?>">
        <?php endif; ?>
        <div class="card-body">
          <h5 class="card-title"><?= $plano['titulo'] ?></h5>
          <p class="card-text"><?= $plano['descricao_curta'] ?></p>
          <p class="text-success fw-bold">R$ <?= number_format($plano['valor'],2,',','.') ?></p>
          <a href="plano.php?id=<?= $plano['id'] ?>" class="btn btn-outline-primary w-100">Mais informações</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<footer class="text-center p-4 mt-5 bg-dark text-white">
  © 2025 AlienNet. Todos os direitos reservados.
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
