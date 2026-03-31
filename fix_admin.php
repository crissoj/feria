<?php
require_once 'config.php';

$password_segura = password_hash('admin123', PASSWORD_BCRYPT);
$email = 'admin@feriapro.com';

$stmt = $pdo->prepare("UPDATE usuarios SET password = ?, rol = 'admin' WHERE email = ?");
$stmt->execute([$password_segura, $email]);

echo "✅ Admin actualizado. Usuario: admin@feriapro.com | Clave: admin123";
echo "<br><a href='login.php'>Ir al Login</a>";
?>