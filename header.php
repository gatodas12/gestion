<?php require_login(); $page = basename($_SERVER['PHP_SELF']); ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($title ?? 'Sistema de Préstamos')?></title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="app-shell">
<aside class="sidebar"><div class="side-brand"><div class="brand-mark small">BTH</div><div><b>Préstamos</b><small>Biblioteca y Laboratorio</small></div></div>
<nav>
<a class="<?= $page==='dashboard.php'?'active':''?>" href="dashboard.php">▦ &nbsp; Inicio</a>
<a class="<?= $page==='students.php'?'active':''?>" href="students.php">♙ &nbsp; Estudiantes</a>
<a class="<?= $page==='materials.php'?'active':''?>" href="materials.php">▤ &nbsp; Materiales</a>
<a class="<?= $page==='loans.php'?'active':''?>" href="loans.php">⇄ &nbsp; Préstamos</a>
<a class="<?= $page==='returns.php'?'active':''?>" href="returns.php">✓ &nbsp; Devoluciones</a>
</nav><div class="side-bottom"><small>Sesión iniciada como</small><b><?=h($_SESSION['full_name'] ?? 'Administrador')?></b><a href="logout.php">Cerrar sesión ↗</a></div></aside>
<main class="main-area"><header class="topbar"><div><span class="eyebrow">GESTIÓN ESCOLAR</span><h2><?=h($title ?? 'Sistema de Préstamos')?></h2></div><span class="user-chip">Administrador</span></header>
<?php if (!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?><div class="alert <?=h($f['type'])?>"><?=h($f['message'])?></div><?php endif; ?>
