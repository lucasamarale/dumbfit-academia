<?php
/**
 * includes/header.php
 * Inclui HTML head, sidebar e abre <main>
 * Variavel $titulo e $ativo_page devem ser definidas antes de incluir
 */
$titulo     = $titulo     ?? 'Dashboard';
$ativo_page = $ativo_page ?? 'dashboard';

$nav = [
    ['id'=>'dashboard',  'icon'=>'bi-speedometer2',           'label'=>'Dashboard',   'url'=>'/dashboard.php'],
    ['id'=>'alunos',     'icon'=>'bi-people-fill',            'label'=>'Alunos',      'url'=>'/alunos.php'],
    ['id'=>'instrutores','icon'=>'bi-person-badge-fill',      'label'=>'Instrutores', 'url'=>'/instrutores.php'],
    ['id'=>'modalidades','icon'=>'bi-activity',               'label'=>'Modalidades', 'url'=>'/modalidades.php'],
    ['id'=>'planos',     'icon'=>'bi-card-list',              'label'=>'Planos',      'url'=>'/planos.php'],
    ['id'=>'matrículas', 'icon'=>'bi-clipboard-check-fill',   'label'=>'Matrículas',  'url'=>'/matriculas.php'],
    ['id'=>'relatórios', 'icon'=>'bi-file-earmark-bar-graph-fill','label'=>'Relatórios','url'=>'/relatórios/index.php'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($titulo) ?> - DumbFit</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<nav class="sidebar">
  <!-- Logo estilo SmartFit -->
  <a href="/dashboard.php" class="df-logo df-logo-sm">
    <span class="df-dumb">dumb</span>
    <span class="df-fitgroup">
      <span class="df-fit">fit</span>
      <svg class="df-smile" viewBox="0 0 100 26" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
        <path d="M3 4 Q50 25 97 4" stroke="#C8FF00" stroke-width="9" stroke-linecap="round"/>
      </svg>
    </span>
  </a>

  <!-- Navegação -->
  <?php foreach ($nav as $item): ?>
    <a href="<?= $item['url'] ?>" class="nav-item <?= $ativo_page === $item['id'] ? 'active' : '' ?>">
      <i class="<?= $item['icon'] ?>"></i>
      <?= $item['label'] ?>
    </a>
  <?php endforeach; ?>

  <!-- Rodape do sidebar -->
  <div class="sb-footer">
    <div class="sb-user">
      <div class="sb-user-avatar"><i class="bi-person-fill"></i></div>
      <div>
        <div class="sb-user-name"><?= htmlspecialchars($_SESSION['nome'] ?? 'Admin') ?></div>
        <div class="sb-user-role">Administrador</div>
      </div>
    </div>
    <a href="/logout.php" class="nav-item" style="margin-bottom:0;">
      <i class="bi-box-arrow-right"></i> Sair
    </a>
  </div>
</nav>

<main class="main-content">
