<?php 
require_once 'config.php'; 
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT p.*, l.nombre_fantasia, l.logo, l.reputacion FROM productos p JOIN locales_puestos l ON p.id_puesto = l.id WHERE p.id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();
include 'includes/header.php'; 
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-6 mb-4">
            <img src="uploads/productos/<?= $p['imagen'] ?>" class="img-fluid rounded-5 shadow-lg w-100" style="height: 450px; object-fit: cover;">
        </div>
        <div class="col-md-6">
            <div class="ps-md-4">
                <div class="d-flex align-items-center mb-2">
                    <img src="uploads/locales/<?= $p['logo'] ?>" class="rounded-circle me-2" width="35">
                    <span class="fw-bold text-muted"><?= $p['nombre_fantasia'] ?></span>
                    <?php if($p['reputacion'] == 'oro'): ?>
                        <span class="badge bg-warning ms-2">RECOMENDADO</span>
                    <?php endif; ?>
                </div>
                <h1 class="display-5 fw-bold"><?= $p['nombre'] ?></h1>
                <h2 class="text-success fw-bold mb-4">$<?= number_format($p['precio'], 0) ?></h2>
                <p class="lead text-muted"><?= $p['descripcion'] ?></p>

                <div class="bg-light p-4 rounded-4 mb-4 border-start border-primary border-4">
                    <h6 class="fw-bold"><i class="fas fa-fire text-danger"></i> ¡ARMÁ TU COMBO!</h6>
                    <p class="small mb-3">Llevá 3 productos distintos de este puesto y obtené <b>10% OFF</b> en el total.</p>
                    
                    <div class="d-flex gap-3 overflow-auto pb-2">
                        <?php 
                        $otros = $pdo->query("SELECT * FROM productos WHERE id_puesto = {$p['id_puesto']} AND id != {$p['id']} LIMIT 3");
                        while($o = $otros->fetch()): ?>
                            <div class="bg-white p-2 rounded-3 shadow-sm text-center" style="min-width: 100px; cursor: pointer;" onclick="sumarAlBolson(<?= $o['id'] ?>)">
                                <img src="uploads/productos/<?= $o['imagen'] ?>" class="rounded-2 mb-1" width="60">
                                <div class="fw-bold x-small">$<?= number_format($o['precio'], 0) ?></div>
                                <div class="text-primary x-small">+ AGREGAR</div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <button onclick="sumarAlBolson(<?= $p['id'] ?>, true)" class="btn btn-primary btn-lg w-100 rounded-pill py-3 fw-bold shadow">
                    <i class="fas fa-handshake me-2"></i> CERRAR TRATO CON EL PUESTO
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function sumarAlBolson(id, redireccionar = false) {
    $.post('ajax/bolson_handler.php', { action: 'agregar', id_prod: id }, function(res) {
        const data = JSON.parse(res);
        if(data.descuento_activo) alert("¡Genial! Activaste el descuento del 10%");
        if(redireccionar) {
            window.location.href = '<?= isset($_SESSION['user_id']) ? "confirmar_trato.php" : "puerta_entrada.php" ?>';
        }
    });
}
</script>