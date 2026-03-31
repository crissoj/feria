<?php
require_once 'config.php';
include 'includes/header.php';

// Obtenemos el ID de la URL
$cat_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Consultamos los datos de la categoría para el título
$stmt_cat = $pdo->prepare("SELECT * FROM categorias WHERE id = ?");
$stmt_cat->execute([$cat_id]);
$categoria_info = $stmt_cat->fetch();

if (!$categoria_info) {
    header("Location: index.php");
    exit();
}
?>

<div class="container mt-5">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
        <li class="breadcrumb-item active"><?= $categoria_info['nombre'] ?></li>
      </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="<?= $categoria_info['icono'] ?> text-primary me-2"></i>
                <?= $categoria_info['nombre'] ?>
            </h2>
            <p class="text-muted">Explorando productos en esta sección</p>
        </div>
        
        <div class="dropdown">
            <button class="btn btn-outline-dark dropdown-toggle rounded-pill" data-bs-toggle="dropdown">Ordenar por</button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" onclick="ordenarProductos('reciente', <?= $cat_id ?>)">Más recientes</a></li>
                <li><a class="dropdown-item" href="#" onclick="ordenarProductos('precio_bajo', <?= $cat_id ?>)">Menor precio</a></li>
            </ul>
        </div>
    </div>

    <div class="row" id="productGrid">
        <?php
        // Carga inicial de la categoría
        $sql = "SELECT p.*, l.nombre_fantasia 
                FROM productos p 
                LEFT JOIN locales_puestos l ON p.id_puesto = l.id 
                WHERE p.id_categoria = ? 
                ORDER BY p.id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$cat_id]);
        $prods = $stmt->fetchAll();

        foreach($prods as $p): 
            $img = !empty($p['imagen']) ? 'assets/img/productos/'.$p['imagen'] : 'assets/img/prod_default.png';
        ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <img src="<?= $img ?>" class="card-img-top" style="height: 160px; object-fit: cover;">
                    <div class="card-body">
                        <small class="text-primary fw-bold text-uppercase" style="font-size: 10px;"><?= $p['nombre_fantasia'] ?></small>
                        <h6 class="fw-bold mb-2"><?= $p['nombre'] ?></h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">$<?= number_format($p['precio'], 0) ?></span>
                            <button onclick="agregarAlCarrito(<?= $p['id'] ?>)" class="btn btn-primary btn-sm rounded-circle shadow">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
// Mantenemos la lógica de ordenamiento AJAX dentro de la categoría fija
function ordenarProductos(criterio, idCat) {
    $.post('ajax/handler.php', { 
        action: 'buscar_productos', 
        orden: criterio,
        cat: idCat 
    }, function(html) {
        $('#productGrid').html(html);
    });
}
</script>

<?php include 'includes/footer.php'; ?>