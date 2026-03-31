<?php
require_once 'config.php';

// Si ya está logueado, lo sacamos de aquí según su rol
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['rol'] == 'admin') header("Location: admin/command_center.php");
    else header("Location: index.php");
    exit();
}

if (isset($_POST['login'])) {
    $email = limpiar($_POST['email']);
    $pass = $_POST['password'];

    // Buscamos al usuario (Admin, Vendedor o Cliente)
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        // SETEO DE SESIÓN GLOBAL
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nombre']  = $user['nombre'];
        $_SESSION['rol']     = $user['rol']; // 'admin', 'vendedor' o 'cliente'

        // REDIRECCIÓN INTELIGENTE
        if ($user['rol'] == 'admin') {
            // El admin tiene un flag extra de seguridad para el Command Center
            $_SESSION['is_god'] = true; 
            header("Location: admin/command_center.php");
        } 
        elseif ($user['rol'] == 'vendedor') {
            // Mandamos al feriante al nuevo onboarding
            header("Location: onboarding.php");
        } 
        else {
            // El cliente va directo a la feria o al onboarding si es nuevo
            header("Location: index.php");
        }
        exit();
    } else {
        $error = "Credenciales incorrectas. Verificá tus datos.";
    }
}

include 'includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="glass-card p-5 animate__animated animate__zoomIn shadow-lg rounded-5" style="background: white; border: 1px solid #eee;">
                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-1">Bienvenido a <span class="text-primary">Feria Pro</span></h3>
                    <p class="text-muted small">Ingresá para gestionar tus tratos</p>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger border-0 small rounded-pill text-center">
                        <i class="fas fa-exclamation-circle me-2"></i> <?= $error ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="mt-4">
                    <div class="mb-3">
                        <label class="small fw-bold ms-2 text-muted">Correo Electrónico</label>
                        <input type="email" name="email" class="form-control rounded-pill py-3 px-4" placeholder="ejemplo@correo.com" required>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between ms-2">
                            <label class="small fw-bold text-muted">Contraseña</label>
                            <a href="#" class="x-small text-decoration-none">¿La olvidaste?</a>
                        </div>
                        <input type="password" name="password" class="form-control rounded-pill py-3 px-4" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" name="login" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">
                        INGRESAR <i class="fas fa-sign-in-alt ms-2"></i>
                    </button>
                </form>
                
                <div class="text-center mt-5">
                    <p class="small text-muted">¿Sos nuevo en la feria? <br> 
                        <a href="registro.php" class="fw-bold text-primary text-decoration-none">Creá tu cuenta aquí</a>
                    </p>
                </div>

                <div class="text-center mt-3">
                    <a href="puerta_trasera_99.php" class="x-small text-muted text-decoration-none opacity-50">Acceso Staff</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>