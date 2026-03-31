<?php
require_once 'config.php';

// Si ya es admin, lo mandamos directo al centro de mando
if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin') {
    header("Location: admin/command_center.php");
    exit();
}

if (isset($_POST['login_master'])) {
    $user_master = limpiar($_POST['user_admin']);
    $pass_master = $_POST['pass_admin'];

    // Buscamos SOLO en el rango de administradores
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND rol = 'admin'");
    $stmt->execute([$user_master]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($pass_master, $admin['password'])) {
        // Seteamos una sesión blindada
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['nombre']  = "ADMIN_MASTER";
        $_SESSION['rol']     = 'admin';
        $_SESSION['is_god']  = true; // Flag extra de seguridad

        header("Location: admin/command_center.php");
        exit();
    } else {
        $error = "ACCESO DENEGADO: Credenciales de nivel 0 no reconocidas.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SISTEMA CORE - ACCESO RESTRINGIDO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #000; color: #0f0; font-family: 'Courier New', monospace; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .terminal-card { border: 1px solid #0f0; padding: 30px; background: #050505; box-shadow: 0 0 20px rgba(0,255,0,0.2); width: 400px; }
        input { background: #000 !important; border: 1px solid #0f0 !important; color: #0f0 !important; border-radius: 0 !important; }
        .btn-matrix { background: #0f0; color: #000; font-weight: bold; border-radius: 0; }
    </style>
</head>
<body>
    <div class="terminal-card">
        <h4 class="mb-4 text-center">CORE_ADMIN_LOGIN_v2.0</h4>
        <?php if(isset($error)) echo "<p class='small text-danger'>$error</p>"; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="x-small">IDENTIDAD_ROOT:</label>
                <input type="text" name="user_admin" class="form-control" placeholder="user@root" required>
            </div>
            <div class="mb-4">
                <label class="x-small">ENCRIPTACIÓN_PASS:</label>
                <input type="password" name="pass_admin" class="form-control" required>
            </div>
            <button type="submit" name="login_master" class="btn btn-matrix w-100">EJECUTAR_ACCESO</button>
        </form>
    </div>
</body>
</html>