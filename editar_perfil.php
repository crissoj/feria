<?php
require_once 'config.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$uid = $_SESSION['user_id'];
$u = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$u->execute([$uid]);
$user = $u->fetch();

// Si es vendedor, cargamos los datos de su puesto
$puesto = null;
if($user['rol'] == 'vendedor') {
    $stmt = $pdo->prepare("SELECT * FROM locales_puestos WHERE usuario_id = ?");
    $stmt->execute([$uid]);
    $puesto = $stmt->fetch();
}

if(isset($_POST['guardar_perfil'])) {
    $nombre = limpiar($_POST['nombre']);
    $tel = limpiar($_POST['telefono']);
    
    // Actualización básica
    $update = $pdo->prepare("UPDATE usuarios SET nombre = ?, telefono = ? WHERE id = ?");
    $update->execute([$nombre, $tel, $uid]);
    $_SESSION['nombre'] = $nombre;

    // Si es vendedor, actualiza su local
    if($user['rol'] == 'vendedor' && $puesto) {
        $nom_fan = limpiar($_POST['nombre_fantasia']);
        $tel_con = limpiar($_POST['telefono_contacto']);
        $upd_puesto = $pdo->prepare("UPDATE locales_puestos SET nombre_fantasia = ?, telefono_contacto = ? WHERE id = ?");
        $upd_puesto->execute([$nom_fan, $tel_con, $puesto['id']]);
    }
    header("Location: editar_perfil.php?msj=ok");
    exit();
}

include 'includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="glass-card p-4 shadow-lg rounded-5 border-0">
                <h3 class="fw-bold mb-4"><i class="fas fa-user-circle me-2 text-primary"></i>Mi Perfil</h3>
                
                <?php if(isset($_GET['msj'])) echo "<div class='alert alert-success rounded-pill small py-2'>¡Cambios guardados con éxito!</div>"; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Nombre Completo</label>
                        <input type="text" name="nombre" class="form-control rounded-pill px-4" value="<?= $user['nombre'] ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="small fw-bold text-muted">WhatsApp Personal</label>
                        <input type="text" name="telefono" class="form-control rounded-pill px-4" value="<?= $user['telefono'] ?>" required>
                    </div>

                    <?php if($user['rol'] == 'vendedor'): ?>
                    <div class="p-4 bg-light rounded-4 mb-4 border border-primary-subtle">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-store me-2"></i>Datos del Puesto</h6>
                        <div class="mb-3">
                            <label class="small fw-bold">Nombre del Local</label>
                            <input type="text" name="nombre_fantasia" class="form-control rounded-pill" value="<?= $puesto['nombre_fantasia'] ?>">
                        </div>
                        <div class="mb-0">
                            <label class="small fw-bold">WhatsApp de Ventas</label>
                            <input type="text" name="telefono_contacto" class="form-control rounded-pill" value="<?= $puesto['telefono_contacto'] ?>">
                        </div>
                    </div>
                    <?php endif; ?>

                    <button type="submit" name="guardar_perfil" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">
                        ACTUALIZAR DATOS <i class="fas fa-save ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>