<?php
require_once 'config.php';
$id = intval($_GET['id']);

// Obtener datos del local y su reputación
$stmt = $pdo->prepare("SELECT l.*, u.nombre as dueno, 
    (SELECT COUNT(*) FROM seguidores WHERE local_id = l.id) as total_seguidores,
    (SELECT COUNT(*) FROM productos WHERE id_puesto = l.id) as total_productos
    FROM locales_puestos l JOIN usuarios u ON l.usuario_id = u.id WHERE l.id = ?");
$stmt->execute([$id]);
$local = $stmt->fetch();

if(!$local) { header("Location: index.php"); exit(); }

include 'includes/header.php';
?>
<div class="container mt-4">
    <div class="glass-card p-4 mb-4 animate__animated animate__fadeIn">
        <div class="row align-items-center">
            <div class="col-md-2 text-center">
                <img src="uploads/locales/<?= $local['logo'] ?>" class="rounded-circle img-fluid border border-3 border-primary shadow" style="width: 120px; height: 120px; object-fit: cover;">
            </div>
            <div class="col-md-7">
                <h2 class="fw-bold mb-1"><?= $local['nombre_fantasia'] ?> 
                    <?php if($local['reputacion'] == 'oro'): ?><i class="fas fa-medal text-warning" title="Vendedor VIP"></i><?php endif; ?>
                </h2>
                <p class="text-muted mb-2"><?= $local['descripcion_corta'] ?></p>
                <div class="d-flex gap-3 small fw-bold">
                    <span><i class="fas fa-star text-warning"></i> <?= $local['total_seguidores'] ?> Seguidores</span>
                    <span><i class="fas fa-shopping-basket text-primary"></i> <?= $local['total_productos'] ?> Productos</span>
                </div>
            </div>
            <div class="col-md-3 text-end">
                <button id="btnSeguir" onclick="toggleSeguir(<?= $local['id'] ?>)" class="btn btn-outline-primary rounded-pill w-100 mb-2">
                    <i class="far fa-star"></i> Seguir Puesto
                </button>
                <a href="https://wa.me/<?= $local['telefono_contacto'] ?>" target="_blank" class="btn btn-success rounded-pill w-100">
                    <i class="fab fa-whatsapp"></i> Contactar
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-3">
            <h4 class="fw-bold">Productos Disponibles</h4>
        </div>
        <?php
        $prods = $pdo->prepare("SELECT * FROM productos WHERE id_puesto = ? AND stock > 0");
        $prods->execute([$id]);
        while($p = $prods->fetch()): ?>
            <div class="col-md-3 mb-4">
                <div class="card product-card border-0 shadow-sm rounded-4 h-100">
                    <img src="uploads/productos/<?= $p['imagen'] ?>" class="card-img-top">
                    <div class="card-body">
                        <h6 class="fw-bold mb-1"><?= $p['nombre'] ?></h6>
                        <p class="text-success fw-bold">$<?= number_format($p['precio'], 0) ?></p>
                        <a href="detalle_producto.php?id=<?= $p['id'] ?>" class="btn btn-dark btn-sm w-100 rounded-pill">Ver Detalle</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>