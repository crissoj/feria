<?php
require_once 'config.php';


// Seguridad: Si no está logueado o es vendedor, lo sacamos de aquí
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if ($_SESSION['rol'] == 'vendedor') {
    header("Location: locales/dashboard.php");
    exit();
}

$uid = $_SESSION['user_id'];

// 1. Obtener datos actualizados del comprador
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$uid]);
$user = $stmt->fetch();

// 2. Procesar actualización de datos (Nombre o WhatsApp)
if (isset($_POST['update_profile'])) {
    $nom = limpiar($_POST['nombre']);
    $tel = limpiar($_POST['telefono']);
    
    $upd = $pdo->prepare("UPDATE usuarios SET nombre = ?, telefono = ? WHERE id = ?");
    $upd->execute([$nom, $tel, $uid]);
    $_SESSION['nombre'] = $nom; 
    header("Location: perfil.php?res=ok");
    exit();
}

include 'includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg rounded-5 overflow-hidden">
                <div class="bg-primary py-5 text-center">
                    <div class="bg-white rounded-circle d-inline-block p-3 shadow-sm mb-3">
                        <i class="fas fa-user fa-3x text-primary"></i>
                    </div>
                    <h5 class="text-white fw-bold mb-0"><?= $user['nombre'] ?></h5>
                    <span class="badge bg-white text-primary rounded-pill px-3 mt-2 text-uppercase" style="font-size: 10px;">
                        Comprador Pro
                    </span>
                </div>
                <div class="card-body p-4">
                    <?php if(isset($_GET['res'])): ?>
                        <div class="alert alert-success rounded-pill text-center py-1 small">¡Datos actualizados!</div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="small fw-bold text-muted">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control rounded-pill border-light bg-light px-3" value="<?= $user['nombre'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold text-muted">WhatsApp (Avisos de retiro)</label>
                            <input type="text" name="telefono" class="form-control rounded-pill border-light bg-light px-3" value="<?= $user['telefono'] ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="small fw-bold text-muted">Email</label>
                            <input type="text" class="form-control rounded-pill border-light bg-light opacity-50 px-3" value="<?= $user['email'] ?>" disabled>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">
                            ACTUALIZAR DATOS
                        </button>
                    </form>
                    
                    <hr class="my-4 opacity-25">
                    <a href="logout.php" class="btn btn-link w-100 text-danger text-decoration-none small fw-bold">
                        <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">Mis Tokens de Retiro</h4>
                <span class="badge bg-dark rounded-pill px-3">Historial</span>
            </div>
            
            <?php
            // Traemos los pedidos del usuario
            $sql_p = "SELECT p.*, l.nombre_fantasia 
                      FROM pedidos p 
                      JOIN locales_puestos l ON p.id_puesto = l.id 
                      WHERE p.usuario_id = ? 
                      ORDER BY p.id DESC";
            $stmt_p = $pdo->prepare($sql_p);
            $stmt_p->execute([$uid]);
            $pedidos = $stmt_p->fetchAll();

            if (empty($pedidos)): ?>
                <div class="bg-white p-5 rounded-5 text-center shadow-sm border border-2 border-dashed">
                    <i class="fas fa-shopping-bag fa-3x text-muted opacity-25 mb-3"></i>
                    <p class="text-muted">Aún no has realizado compras.</p>
                    <a href="index.php" class="btn btn-outline-primary rounded-pill px-4">Ir a la feria</a>
                </div>
            <?php else: 
                foreach ($pedidos as $ped):
                    $is_pend = ($ped['estado'] == 'pendiente');
                ?>
                <div class="card border-0 shadow-sm rounded-4 mb-3 animate__animated animate__fadeIn">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1"><?= date('d/m/Y - H:i', strtotime($ped['fecha'])) ?>hs</small>
                                <h6 class="fw-bold mb-0 text-dark" style="font-size: 1.1rem;"><?= $ped['nombre_fantasia'] ?></h6>
                                <div class="mt-2">
                                    <span class="badge bg-<?= $is_pend ? 'warning text-dark' : 'success' ?> rounded-pill px-3">
                                        <?= strtoupper($ped['estado']) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <small class="text-muted d-block">Total</small>
                                <span class="fw-bold text-dark h5">$<?= number_format($ped['total'], 0) ?></span>
                            </div>
                            <div class="col-md-3 text-end">
                                <small class="text-muted d-block">Token</small>
                                <span class="h4 fw-bold text-primary font-monospace" style="letter-spacing: 2px;">
                                    <?= $ped['token'] ?>
                                </span>
                            </div>
                        </div>
                        
                        <?php if($is_pend): ?>
                        <div class="mt-3 py-2 px-3 bg-light rounded-3 small border-start border-warning border-4">
                            <i class="fas fa-qrcode me-2 text-warning"></i>
                            Presentá este token en el puesto para retirar tu bolsa.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; 
            endif; ?>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8f9fa; }
    .border-dashed { border-style: dashed !important; }
    .card { transition: transform 0.2s; }
    .card:hover { transform: translateY(-3px); }
</style>

<?php include 'includes/footer.php'; ?>