<?php
require_once 'config.php';
permitirSolo(['cliente', 'local', 'admin']); // Cualquier usuario logueado puede comprar

if (empty($_SESSION['carrito'])) {
    header("Location: index.php");
    exit();
}

// Obtener detalles del carrito
$ids = array_keys($_SESSION['carrito']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT p.*, l.nombre_fantasia, l.lat as l_lat, l.lng as l_lng 
                       FROM productos p 
                       JOIN locales_puestos l ON p.id_puesto = l.id 
                       WHERE p.id IN ($placeholders)");
$stmt->execute($ids);
$productos_carrito = $stmt->fetchAll();

$total_compra = 0;
// Agrupamos por puesto para generar pedidos separados si compra en varios locales
$pedidos_por_puesto = [];

foreach ($productos_carrito as $p) {
    $cantidad = $_SESSION['carrito'][$p['id']];
    $subtotal = $p['precio'] * $cantidad;
    $total_compra += $subtotal;
    $pedidos_por_puesto[$p['id_puesto']]['productos'][] = $p;
    $pedidos_por_puesto[$p['id_puesto']]['total'] += $subtotal;
}

include 'includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-7">
            <div class="glass-card p-4 mb-4">
                <h4 class="fw-bold mb-4"><i class="fas fa-map-marker-alt text-primary"></i> Punto de Entrega</h4>
                <p class="small text-muted">Confirma tu ubicación en el mapa para que el feriante sepa dónde entregarte o calcular la distancia.</p>
                <div id="map-checkout" style="height: 350px;" class="rounded-4 mb-3 border"></div>
                
                <form action="procesar_pedido.php" method="POST" id="form-checkout">
                    <input type="hidden" name="lat" id="cli_lat">
                    <input type="hidden" name="lng" id="cli_lng">
                    <div class="mb-3">
                        <label class="small fw-bold">Dirección / Referencias de entrega</label>
                        <textarea name="referencias" class="form-control rounded-4" rows="3" placeholder="Ej: Puerta blanca, timbre 2, o 'Estoy en el banco de la plaza'..." required></textarea>
                    </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="glass-card p-4 shadow-lg border-primary">
                <h5 class="fw-bold mb-4">Resumen de tu Pedido</h5>
                <div class="mb-4">
                    <?php foreach($productos_carrito as $p): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small"><?= $_SESSION['carrito'][$p['id']] ?>x <?= $p['nombre'] ?></span>
                            <span class="fw-bold small">$<?= number_format($p['precio'] * $_SESSION['carrito'][$p['id']], 0) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="h5 fw-bold text-dark">Total a pagar:</span>
                    <span class="h3 fw-bold text-primary">$<?= number_format($total_compra, 0) ?></span>
                </div>

                <div class="alert alert-info small rounded-4 border-0">
                    <i class="fas fa-shield-alt"></i> Al confirmar, se generará un <b>Token de Seguridad</b> que deberás mostrar al feriante al recibir tus productos.
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow">
                    CONFIRMAR Y GENERAR TOKEN <i class="fas fa-arrow-right ms-2"></i>
                </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Inicializar mapa de checkout
const mapC = initMapaInteractuante('map-checkout', -43.248, -65.305, function(lat, lng, address) {
    document.getElementById('cli_lat').value = lat;
    document.getElementById('cli_lng').value = lng;
    console.log("Ubicación de entrega fijada en: " + address);
});
</script>