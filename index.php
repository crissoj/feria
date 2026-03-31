<?php
require_once 'config.php';
include 'includes/header.php';
?>

<div class="container-fluid bg-hero py-5 mb-5 shadow-sm" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container text-center py-5">
        <h1 class="display-3 fw-bold animate__animated animate__fadeInDown">Feria Pro <span class="text-primary">OK</span></h1>
        <p class="lead text-muted mb-4 animate__animated animate__fadeInUp animate__delay-1s">
            La feria de tu barrio, ahora con el poder de la tecnología.
        </p>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="glass-card p-2 d-flex shadow-lg bg-white rounded-pill">
                    <input type="text" id="searchInput" class="form-control border-0 bg-transparent py-3 ps-4 rounded-pill" placeholder="¿Qué buscas hoy? (Pan, verduras, artesanías...)">
                    <button onclick="buscarAhora()" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">BUSCAR</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-3">
            <div class="glass-card p-4 mb-4 border-0 shadow-sm rounded-4 bg-white">
                <h6 class="fw-bold mb-3"><i class="fas fa-th-large me-2 text-primary"></i>Categorías</h6>
                <div class="list-group list-group-flush">
                    <a href="index.php" class="list-group-item list-group-item-action border-0 small rounded-3 mb-1">Todas las categorías</a>
                    <?php
                    $cats = $pdo->query("SELECT * FROM categorias ORDER BY nombre ASC");
                    while($c = $cats->fetch()): ?>
                        <a href="#" onclick="filtrarCat(<?= $c['id'] ?>)" class="list-group-item list-group-item-action border-0 small rounded-3 mb-1">
                            <i class="<?= $c['icono'] ?> me-2 text-muted"></i> <?= $c['nombre'] ?>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>

            <?php 
            if(file_exists('includes/social_feed_widget.php')) include 'includes/social_feed_widget.php'; 
            ?>
        </div>

        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0" id="sectionTitle">Productos Recientes</h4>
                <div class="dropdown">
                    <button class="btn btn-white btn-sm dropdown-toggle rounded-pill shadow-sm border" data-bs-toggle="dropdown">Ordenar por</button>
                    <ul class="dropdown-menu border-0 shadow">
                        <li><a class="dropdown-item" href="#" onclick="ordenarProductos('reciente')">Más recientes</a></li>
                        <li><a class="dropdown-item" href="#" onclick="ordenarProductos('precio_bajo')">Menor precio</a></li>
                        <li><a class="dropdown-item" href="#" onclick="ordenarProductos('precio_alto')">Mayor precio</a></li>
                    </ul>
                </div>
            </div>

            <div class="row" id="productGrid">
                <?php
                $stmt = $pdo->query("SELECT p.*, l.nombre_fantasia 
                                   FROM productos p 
                                   LEFT JOIN locales_puestos l ON p.id_puesto = l.id 
                                   ORDER BY p.id DESC LIMIT 12");
                
                $productos = $stmt->fetchAll();


 
// Lógica PHP simulada: 
// Si el usuario NO está validado, mostramos el rango borroso
$mostrarReal = (isset($_SESSION['user_validado']) && $_SESSION['user_validado'] == true);
$planVendedor = $pr['plan_vendedor']; // 'inicial' o 'impulso'

                if(count($productos) > 0):
                    foreach($productos as $p): ?>
                        <div class="col-md-4 mb-4 animate__animated animate__fadeIn">
                            <div class="card product-card h-100 border-0 shadow-sm rounded-4 position-relative overflow-hidden">
                                
                                <img src="assets/img/productos/<?= $p['imagen'] ?>" 
                                     class="card-img-top" 
                                     style="height: 200px; object-fit: cover;"
                                     onerror="this.src='assets/img/prod_default.png'">
                                
                                <div class="card-body">
                                    <small class="text-primary fw-bold text-uppercase" style="font-size: 10px;">
                                        <?= $p['nombre_fantasia'] ?: 'Feria' ?>
                                    </small>
                                    <h6 class="fw-bold mb-1 mt-1"><?= $p['nombre'] ?></h6>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <?php 
// Lógica PHP simulada: 
// Si el usuario NO está validado, mostramos el rango borroso
$mostrarReal = (isset($_SESSION['user_validado']) && $_SESSION['user_validado'] == true);
$planVendedor = $pr['plan_vendedor']; // 'inicial' o 'impulso'
?>

<div class="precio-container my-3 p-2 bg-light rounded-3 text-center border">
    <?php 
    // Calculamos los valores en PHP para que no haya "parpadeo" al cargar
    $esImpulso = (isset($p['plan_vendedor']) && $p['plan_vendedor'] == 'impulso');
    $porcentaje = $esImpulso ? 0.20 : 0.40;
    
    $min = $p['precio'] * (1 - $porcentaje);
    $max = $p['precio'] * (1 + $porcentaje);
    $validado = isset($_SESSION['user_validado']) && $_SESSION['user_validado'] == true;
    ?>

    <?php if($validado): ?>
        <span class="fw-bold text-primary fs-5">$<?= number_format($p['precio'], 0, ',', '.') ?></span>
    <?php else: ?>
        <small class="text-muted d-block" style="font-size: 0.7rem; letter-spacing: 1px;">RANGO ESTIMADO</small>
        <span class="fw-bold text-dark fs-6">
            $<?= number_format($min, 0, ',', '.') ?> — $<?= number_format($max, 0, ',', '.') ?>
        </span>
        <div class="small text-primary mt-1" style="font-size: 0.65rem;">
            <i class="fas fa-lock me-1"></i> Validáte para ver precio final
        </div>
    <?php endif; ?>
</div>
                                        <div class="btn-group">
                                            <a href="producto_detalle.php?id=<?= $p['id'] ?>" class="btn btn-light btn-sm rounded-circle me-1 border">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" 
                                                    onclick="sumarAlBolson(<?= $p['id'] ?>)" 
                                                    class="btn btn-primary rounded-pill px-3 shadow-sm">
                                                <i class="fas fa-plus me-1"></i> Agregar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; 
                else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3 opacity-25"></i>
                        <p class="text-muted">No encontramos productos en este momento. ¡Vuelve pronto!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRegistroIdentidad" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-5 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <i class="fab fa-whatsapp fa-4x text-success animate__animated animate__pulse animate__infinite"></i>
                </div>
                
                <h4 class="fw-bold mb-2">Validación vía WhatsApp</h4>
                <p class="text-muted small mb-4" id="modalMensaje">
                    Para ver precios finales y confirmar tu bolsa, simplemente envía el mensaje predefinido. 
                    <strong>Es instantáneo.</strong>
                </p>
                
                <div class="d-grid gap-2 mb-3">
                    <a href="https://wa.me/15551402132?text=Validar%20mi%20identidad%20en%20FeriaPro%20ID:<?= session_id() ?>" 
                       target="_blank" 
                       onclick="iniciarChequeoValidacion()"
                       class="btn btn-success rounded-pill py-3 fw-bold shadow-sm">
                        <i class="fab fa-whatsapp me-2"></i> ENVIAR MENSAJE AHORA
                    </a>

                    <button onclick="location.reload()" class="btn btn-link btn-sm text-decoration-none text-muted">
                        Ya envié el mensaje, actualizar precios
                    </button>
                </div>
                
                <hr class="my-4 opacity-25">

                <div class="small text-muted mb-2">Otras formas de validar:</div>
                <div class="d-flex justify-content-center gap-2">
                    <a href="auth/google.php" class="btn btn-light btn-sm rounded-pill border px-3">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" width="14" class="me-1"> Google
                    </a>
                    <a href="auth/instagram.php" class="btn btn-light btn-sm rounded-pill border px-3">
                        <i class="fab fa-instagram text-danger me-1"></i> Instagram
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
/**
 * Las funciones de búsqueda y filtrado se mantienen, 
 * pero ahora apuntan a los botones corregidos.
 */

function buscarAhora() {
    let query = $('#searchInput').val();
    if(query.length < 2) return;
    
    $.post('ajax/handler.php', { action: 'buscar_productos', query: query }, function(html) {
        $('#productGrid').html(html);
        $('#sectionTitle').text('Resultados para: ' + query);
    });
}

function filtrarCat(id) {
    $.post('ajax/handler.php', { action: 'buscar_productos', cat: id }, function(html) {
        $('#productGrid').html(html);
        $('#sectionTitle').text('Categoría Seleccionada');
    });
}

function ordenarProductos(criterio) {
    $.post('ajax/handler.php', { 
        action: 'buscar_productos', 
        orden: criterio
    }, function(html) {
        $('#productGrid').html(html);
        $('#sectionTitle').text('Productos ordenados por ' + criterio.replace('_', ' '));
    });
}

// Nota: La función sumarAlBolson(id) NO hace falta ponerla aquí 
// porque ya vive en el footer.php y es global.
</script>