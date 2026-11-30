<?php
require_once 'config.php';
if (logged_in()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, username, password_hash, full_name FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        redirect('dashboard.php');
    }
    $error = 'Usuario o contraseña incorrectos.';
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Iniciar sesión</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-body"><main class="login-card">
<div class="brand-mark">BTH</div><p class="eyebrow">UNIDAD EDUCATIVA LICEO ANTOFAGASTA</p><h1>Sistema de Préstamos</h1><p class="muted">Biblioteca y Laboratorio</p>
<?php if ($error): ?><div class="alert error"><?=h($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
<label>Usuario</label><input name="username" required autocomplete="username" placeholder="Ingresa tu usuario">
<label>Contraseña</label><input type="password" name="password" required autocomplete="current-password" placeholder="Ingresa tu contraseña">
<button class="btn primary full" type="submit">Ingresar</button></form>
<p class="hint">Acceso inicial: <b>admin</b> / <b>admin123</b>. Cambia esta contraseña después de ingresar.</p>
</main></body></html>
