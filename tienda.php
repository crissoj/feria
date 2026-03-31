<?php
require_once 'config.php';

// Validar que venga un ID de tienda
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id_tienda = intval($_GET['id']);

// 1. Obtener datos de la tienda
$stmt = $pdo->prepare("SELECT * FROM locales_puestos WHERE id = ?");
$stmt->execute([$id_tienda]);
$tienda = $stmt->fetch();

if (!$tienda) {
    die("La tienda no existe.");
}

// 2. Lógica de Horario (Abierto/Cerrado) mejorada
$horarios = json_decode($tienda['horarios'], true);
$dia_hoy = date('l'); 
$dias_traducidos = [
    'Monday' => 'Lunes', 'Tuesday' => 'Martes', 'Wednesday' => 'Miércoles',
    'Thursday' => 'Jueves', 'Friday' => 'Viernes', 'Saturday' => 'Sábado', 'Sunday' => 'Domingo'
];
$dia_es = $dias_traducidos[$dia_hoy];

$esta_abierto = false;
$hora_actual = date('H:i');

if (isset($horarios[$dia_es])) {
    $apertura = $horarios[$dia_es]['open'];
    $cierre = $horarios[$dia_es]['close'];
    // Validamos que no sea feriado o que el horario no esté vacío
    if (!empty($apertura) && !empty($cierre)) {
        if ($hora_actual >= $apertura && $hora_actual <= $cierre) {
            $esta_abierto = true;
        }
    }
}

include 'includes/header.php';
?>

<div class="container mt-4 mb-5">
    <div class="card border-0 shadow-sm rounded-5 overflow-hidden mb-4">
        <div class="card-body p-4 p-md-5 bg-white">
            <div class="row align-items-center">
                <div class="col-md-auto text-center mb-3 mb-md-0">
                    <img src="assets/img/puestos/<?= $tienda['logo'] ?: 'default_store.png' ?>" 
                         class="rounded-4 shadow-sm border" style="width: 120px; height: 120px; object-fit: cover;"
                         onerror="this.src='assets/img/default_store.png'">
                </div>
                <div class="col-md text-center text-md-start">
                    <div class="d-flex align-items-center justify-content-center justify-content-md-start flex-wrap">
                        <h2 class="fw-bold mb-0 me-3"><?= $tienda['nombre_fantasia'] ?></h2>
                        <?php if($esta_abierto): ?>
                            <span class="badge bg-success rounded-pill px-3 py-2 animate__animated animate__pulse animate__infinite">ABIERTO AHORA</span>
                        <?php else: ?>
                            <span class="badge bg-danger rounded-pill px-3 py-2">CERRADO</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-muted mt-2 mb-0">
                        <i class="fas fa-clock me-1 text-primary"></i> 
                        Hoy <?= $dia_es ?>: <?= $horarios[$dia_es]['open'] ?? '--:--' ?> a <?= $horarios[$dia_es]['close'] ?? '--:--' ?>
                    </p>
                </div>
            </div>
        </div>
        <div class="card-footer bg-primary text-white border-0 py-3 px-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-map-marker-alt fa-lg me-3"></i>
                <div>
                    <small class="d-block opacity-75 fw-bold text-uppercase" style="font-size: 10px;">Referencia para encontrarnos:</small>
                    <span class="fw-semibold"><?= $tienda['direccion'] ?: 'Ubicación marcada en el mapa principal.' ?></span>
                </div>
            </div>
        </div>
    </div>

    <h4 class="fw-bold mb-4 mt-5"><i class="fas fa-shopping-bag text-primary me-2"></i>Productos disponibles</h4>
    
    <div class="row g-4">
        <?php
        // Filtramos solo productos con stock > 0
        $stmt_prods = $pdo->prepare("SELECT * FROM productos WHERE id_puesto = ? AND stock > 0");
        $stmt_prods->execute([$id_tienda]);
        $productos = $stmt_prods->fetchAll();

        if(empty($productos)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted opacity-25 mb-3"></i>
                <h5 class="text-muted">No hay productos cargados en este momento.</h5>
            </div>
        <?php endif;

        foreach($productos as $p): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 product-card animate__animated animate__fadeIn">
                    <img src="assets/img/productos/<?= $p['imagen'] ?: 'default_prod.png' ?>" 
                         class="card-img-top rounded-t-4" style="height: 180px; object-fit: cover;"
                         onerror="this.src='assets/img/prod_default.png'">
                    <div class="card-body p-3 d-flex flex-column">
                        <h6 class="fw-bold mb-1 text-truncate"><?= $p['nombre'] ?></h6>
                        <p class="text-primary fw-bold mb-3">$<?= number_format($p['precio'], 0, ',', '.') ?></p>
                        
                        <div class="mt-auto">
                            <?php if($esta_abierto): ?>
                                <button onclick="sumarAlBolson(<?= $p['id'] ?>)" 
                                        class="btn btn-primary rounded-pill w-100 fw-bold btn-sm shadow-sm">
                                    <i class="fas fa-plus me-1"></i> AGREGAR
                                </button>
                            <?php else: ?>
                                <button class="btn btn-light w-100 rounded-pill fw-bold btn-sm text-muted border" disabled>
                                    CERRADO
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    body { background: #f8f9fa; }
    .product-card { transition: all 0.3s ease; border: 1px solid transparent !important; }
    .product-card:hover { transform: translateY(-8px); border-color: #6366f1 !important; }
    .rounded-t-4 { border-top-left-radius: 1rem !important; border-top-right-radius: 1rem !important; }
    .btn-primary { background: #6366f1; border: none; }
    .btn-primary:hover { background: #4f46e5; }
</style>

<?php include 'includes/footer.php'; ?>