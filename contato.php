<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contato - AlienNet</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php require_once 'navbar.php'; ?>

<section class="container my-5">
  <h2 class="mb-4 text-center">Contato</h2>
  <form class="mx-auto" style="max-width:600px;">
    <input type="text" class="form-control mb-2" placeholder="Seu nome" required>
    <input type="email" class="form-control mb-2" placeholder="Seu email" required>
    <input type="tel" class="form-control mb-2" placeholder="Telefone" required>
    <textarea class="form-control mb-2" placeholder="Mensagem" rows="4" required></textarea>
    <button class="btn btn-primary w-100">Enviar</button>
  </form>
</section>

<footer class="text-center p-4 mt-5 bg-dark text-white">
  © 2025 AlienNet. Todos os direitos reservados.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
