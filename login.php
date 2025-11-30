<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - AlienNet</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">
<style>
  body {
    background-color: #0f0f0f;
    color: white;
    font-family: 'Orbitron', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0;
  }

  .login-card {
    background-color: #1a1a1a;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0,0,0,0.7);
    width: 100%;
    max-width: 400px;
  }

  .login-card h2 {
    text-align: center;
    margin-bottom: 1.5rem;
    color: #2c9bff;
  }

  .form-control {
    background-color: #222;
    border: none;
    color: white;
    border-radius: 6px;
  }

  .form-control::placeholder {
    color: #aaa;
    opacity: 1;
  }

  .form-control:focus {
    background-color: #222;
    color: white;
    border-color: #2c9bff;
    box-shadow: 0 0 0 0.2rem rgba(44, 155, 255, 0.25);
  }

  .btn-login {
    background-color: #2c9bff;
    border: none;
    width: 100%;
    font-weight: bold;
  }

  .btn-login:hover {
    background-color: #1f7cd1;
  }

  .btn-voltar {
    background-color: #6c757d;
    border: none;
    width: 100%;
    font-weight: bold;
  }

  .btn-voltar:hover {
    background-color: #5a6268;
  }

  #msg {
    text-align: center;
    margin-top: 0.75rem;
    font-weight: 500;
  }

  .login-footer {
    margin-top: 1.5rem;
  }
</style>
</head>
<body>

<div class="login-card">
  <h2>AlienNet Login</h2>
  <form id="loginForm">
    <div class="mb-3">
      <input type="email" name="email" placeholder="Email" class="form-control" required>
    </div>
    <div class="mb-3">
      <input type="password" name="senha" placeholder="Senha" class="form-control" required>
    </div>
    <button class="btn btn-login mb-2 w-100">Entrar</button>
    <div id="msg" class="text-danger"></div>
  </form>

  <div class="login-footer">
    <a href="home.php" class="btn btn-voltar w-100">Voltar à página inicial</a>
  </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', e=>{
  e.preventDefault();
  const data = new FormData(e.target);
  fetch('api/login.php', { method:'POST', body:data })
    .then(res=>res.json())
    .then(resp=>{
      if(resp.success) window.location.href='dashboard.php';
      else document.getElementById('msg').textContent = resp.msg;
    });
});
</script>

</body>
</html>
