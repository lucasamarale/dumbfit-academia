<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: /dashboard.php');
    exit;
}
require_once 'config/db.php';

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha   = trim($_POST['senha']   ?? '');
    // Credenciais fixas para demo — em producao use tabela de usuarios com bcrypt
    if ($usuario === 'admin' && $senha === 'admin123') {
        $_SESSION['usuario_id'] = 1;
        $_SESSION['nome']       = 'Administrador';
        header('Location: /dashboard.php');
        exit;
    }
    $erro = 'Usuario ou senha invalidos.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DumbFit - Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="login-page">
  <div class="login-card">

    <!-- Logo estilo SmartFit -->
    <div style="display:flex;justify-content:center;margin-bottom:36px;">
      <div class="df-logo df-logo-lg">
        <span class="df-dumb">dumb</span>
        <span class="df-fitgroup">
          <span class="df-fit">fit</span>
          <svg class="df-smile" viewBox="0 0 100 26" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M3 4 Q50 25 97 4" stroke="#C8FF00" stroke-width="9" stroke-linecap="round"/>
          </svg>
        </span>
      </div>
    </div>

    <div class="login-title">Bem-vindo de volta</div>
    <div class="login-sub">Acesse o painel de gerenciamento da academia</div>

    <?php if ($erro): ?>
      <div class="alert alert-danger"><i class="bi-exclamation-circle"></i> <?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="fg">
        <label>Usuario</label>
        <input type="text" name="usuario" placeholder="admin" value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>" autofocus>
      </div>
      <div class="fg">
        <label>Senha</label>
        <div class="input-wrap">
          <input type="password" name="senha" id="senha-input" placeholder="••••••••">
          <button type="button" id="toggle-senha" class="input-icon">
            <i class="bi-eye" id="olho-icon"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn btn-lime btn-full" style="padding:14px;font-size:15px;margin-top:4px;">
        <i class="bi-box-arrow-in-right"></i> Entrar
      </button>
    </form>

    <p style="font-size:12px;color:var(--sub);margin-top:20px;text-align:center;">
      Acesso demo: <strong style="color:var(--tx);">admin</strong> / <strong style="color:var(--tx);">admin123</strong>
    </p>
  </div>
</div>
<script>
document.getElementById('toggle-senha').addEventListener('click', function() {
    const inp  = document.getElementById('senha-input');
    const icon = document.getElementById('olho-icon');
    if (inp.type === 'password') { inp.type = 'text'; icon.className = 'bi-eye-slash'; }
    else                         { inp.type = 'password'; icon.className = 'bi-eye'; }
});
</script>
</body>
</html>
