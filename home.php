<?php require_once __DIR__ . "/classes/Plano.php"; 
$planoObj = new Plano("localhost","aliennet","root","");
$planos = $planoObj->listar();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AlienNet - Internet Alienígena</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
body { padding-top:70px; font-family: 'Arial', sans-serif; background:#f4f4f4; }
.hero { height:70vh; display:flex; justify-content:center; align-items:center; text-align:center; background:url('https://img-cdi.tytotech.com.br/info-bras-telecom/banners/131d8e39-11b2-42e3-8486-503c1e77f4a9.webp') center/cover no-repeat; color:#fff; position:relative; }
.hero::after { content:''; position:absolute; inset:0; background:rgba(0,0,0,0.5); }
.hero .content { position:relative; z-index:2; }
.card { transition: transform .3s; }
.card:hover { transform: translateY(-5px); }
footer { background:#222; color:#fff; }
</style>
</head>
<body>

<?php require_once 'navbar.php'; ?>

<header class="hero">
  <div class="content">
    <h1 class="display-4">AlienNet</h1>
    <p class="lead">Conectividade de outro mundo</p>
    <a href="produtos.php" class="btn btn-primary btn-lg mt-3">Ver Planos</a>
  </div>
</header>



<footer class="text-center p-4 mt-5">
  © 2025 AlienNet. Todos os direitos reservados.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
