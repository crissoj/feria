<?php
require_once 'config.php';

if (isset($_POST['registrar'])) {
    $nombre = limpiar($_POST['nombre']);
    $email  = limpiar($_POST['email']);
    $pass   = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $tel    = limpiar($_POST['telefono']);
    
    // IMPORTANTE: El valor del radio ahora debe ser 'vendedor' para coincidir con la DB
    $rol    = limpiar($_POST['rol']); 

    // Verificar si el email ya existe
    $check = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $check->execute([$email]);
    
    if ($check->fetch()) {
        $error = "Este correo ya está registrado. Intenta iniciar sesión.";
    } else {
        $pdo->beginTransaction();
        try {
            // 1. Insertar Usuario (Aseguramos que 'vendedor' entre correctamente)
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol, telefono) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $email, $pass, $rol, $tel]);
            $new_user_id = $pdo->lastInsertId();

            // 2. Si es 'vendedor', crear su entrada en la tabla de puestos
            if ($rol == 'vendedor') {
                $stmt_local = $pdo->prepare("INSERT INTO locales_puestos (usuario_id, nombre_fantasia, telefono_contacto) VALUES (?, ?, ?)");
                $stmt_local->execute([$new_user_id, "Puesto de $nombre", $tel]);
            }

            $pdo->commit();
            
            // Auto-login tras registro para mejorar la experiencia
            $_SESSION['user_id'] = $new_user_id;
            $_SESSION['nombre'] = $nombre;
            $_SESSION['rol'] = $rol;

            header("Location: onboarding.php?bienvenido=1");
            exit();
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error en el servidor: " . $e->getMessage();
        }
    }
}
include 'includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="glass-card p-5 animate__animated animate__fadeInUp shadow-lg rounded-5 border-0">
                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-1">Crea tu cuenta</h3>
                    <p class="text-muted small">Sumate a la red de comercio barrial de Trelew.</p>
                </div>
                
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger border-0 small rounded-pill text-center"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="small fw-bold text-muted ms-2">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control rounded-pill px-4" placeholder="Ej: Juan Pérez" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small fw-bold text-muted ms-2">Tu Email</label>
                            <input type="email" name="email" class="form-control rounded-pill px-4" placeholder="tu@email.com" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small fw-bold text-muted ms-2">WhatsApp</label>
                            <input type="text" name="telefono" class="form-control rounded-pill px-4" placeholder="2804123456" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="small fw-bold text-muted ms-2">Contraseña</label>
                            <input type="password" name="password" class="form-control rounded-pill px-4" placeholder="••••••••" required>
                        </div>
                        
                        <div class="col-md-12 mb-4 mt-2">
                            <label class="small fw-bold text-muted d-block mb-2 ms-2">¿Cuál es tu objetivo?</label>
                            <div class="d-flex gap-3">
                                <input type="radio" class="btn-check" name="rol" id="rol_cliente" value="cliente" checked>
                                <label class="btn btn-outline-primary w-100 rounded-pill py-2 fw-bold" for="rol_cliente">
                                    <i class="fas fa-shopping-bag me-2"></i>Comprar
                                </label>

                                <input type="radio" class="btn-check" name="rol" id="rol_vendedor" value="vendedor">
                                <label class="btn btn-outline-primary w-100 rounded-pill py-2 fw-bold" for="rol_vendedor">
                                    <i class="fas fa-store me-2"></i>Vender
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" name="registrar" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">
                        REGISTRARME AHORA <i class="fas fa-chevron-right ms-2"></i>
                    </button>
                    
                    <div class="text-center mt-4">
                        <p class="small text-muted">¿Ya tenés cuenta? <a href="login.php" class="fw-bold text-decoration-none">Iniciá sesión acá</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>