<?php
// 1. Errores visibles para saber qué pasa
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';
include 'includes/header.php';

// 2. Recuperar Token de la URL
$token = $_GET['token'] ?? null;

if (!$token) {
    echo "<div class='container mt-5 text-center'><h3>Error: No se recibió ningún Token.</h3><a href='index.php' class='btn btn-primary'>Volver al inicio</a></div>";
    include 'includes/footer.php';
    exit();
}

try {
    // 3. Buscar datos del pedido
    // IMPORTANTE: Asegurate que las columnas coincidan con tu tabla (id_puesto, token)
    $stmt = $pdo->prepare("
        SELECT p.*, lp.nombre_fantasia, lp.logo 
        FROM pedidos p 
        INNER JOIN locales_puestos lp ON p.id_puesto = lp.id 
        WHERE p.token = ? 
        LIMIT 1
    ");
    $stmt->execute([$token]);
    $pedido = $stmt->fetch();

    if (!$pedido) {
        throw new Exception("El Token <b>$token</b> no existe en la base de datos.");
    }

} catch (Exception $e) {
    echo "<div class='container mt-5 text-center px-4'>";
    echo "<div class='alert alert-danger rounded-4 shadow-sm'>";
    echo "<i class='fas fa-exclamation-triangle fa-2x mb-3'></i>";
    echo "<h4>¡Ups! Algo salió mal</h4>";
    echo "<p class='mb-0'>" . $e->getMessage() . "</p>";
    echo "</div>";
    echo "<a href='index.php' class='btn btn-dark rounded-pill mt-3'>Volver a la Feria</a>";
    echo "</div>";
    include 'includes/footer.php';
    exit();
}
?>

<div class="container mt-5 mb-5 text-center animate__animated animate__fadeIn">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            
            <div class="success-icon mb-4">
                <i class="fas fa-check-circle text-success fa-5x"></i>
            </div>

            <h2 class="fw-bold">¡Pedido Confirmado!</h2>
            <p class="text-muted">Tu reserva en <b><?= htmlspecialchars($pedido['nombre_fantasia']) ?></b> está lista.</p>

            <div class="card border-0 shadow-lg rounded-5 overflow-hidden mb-4" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%); color: white;">
                <div class="card-body py-5">
                    <p class="text-uppercase small fw-bold opacity-75 mb-2" style="letter-spacing: 2px;">Token de Retiro</p>
                    <h1 class="display-1 fw-bold mb-0" style="letter-spacing: 5px; font-family: monospace;"><?= $pedido['token'] ?></h1>
                </div>
                <div class="bg-dark bg-opacity-25 p-3">
                    <img src="uploads/locales/<?= $pedido['logo'] ?>" class="rounded-circle border border-2 border-white me-2" width="35" height="35" style="object-fit: cover;">
                    <span class="fw-bold"><?= $pedido['nombre_fantasia'] ?></span>
                </div>
            </div>

            <div class="bg-light p-4 rounded-4 text-start border mb-4">
                <h6 class="fw-bold text-primary"><i class="fas fa-walking me-2"></i> Próximos pasos:</h6>
                <ul class="small text-muted ps-3 mb-0">
                    <li class="mb-2">Dirigite al puesto físico en la feria.</li>
                    <li class="mb-2">Mostrale este <b>Token</b> al feriante.</li>
                    <li>Aboná tu pedido y retirá tus productos.</li>
                </ul>
            </div>

            <div class="d-grid gap-2">
                <button onclick="window.print()" class="btn btn-outline-secondary rounded-pill fw-bold">
                    <i class="fas fa-print me-2"></i> Guardar Comprobante
                </button>
                <a href="index.php" class="btn btn-primary btn-lg rounded-pill fw-bold shadow">
                    VOLVER AL INICIO
                </a>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
<script>
    var end = Date.now() + (2 * 1000);
    var colors = ['#4f46e5', '#22c55e', '#ffffff'];

    (function frame() {
        confetti({ particleCount: 3, angle: 60, spread: 55, origin: { x: 0 }, colors: colors });
        confetti({ particleCount: 3, angle: 120, spread: 55, origin: { x: 1 }, colors: colors });
        if (Date.now() < end) { requestAnimationFrame(frame); }
    }());
</script>

<?php include 'includes/footer.php'; ?>