
<?php
require_once 'config.php';

$nueva_clave = password_hash('admin123', PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "UPDATE users SET password_hash = ? WHERE username = ?"
);

$stmt->execute([$nueva_clave, 'admin']);

if ($stmt->rowCount() > 0) {
    echo "Contraseña restablecida correctamente.";
} else {
    echo "No se modificó el registro. Comprueba que exista el usuario admin.";
}
?>
