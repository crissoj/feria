<?php
// confirmar_trato.php
require_once 'config.php';

if (!isset($_SESSION['bolson']) || empty($_SESSION['bolson']) || !isset($_SESSION['user_id'])) {
    header("Location: puerta_entrada.php?error=sesion_vacia");
    exit();
}

$nombre_cliente = $_SESSION['temp_nombre'] ?? 'Cliente';
include 'includes/header.php';

// Obtener datos del puesto
$id_puesto = key($_SESSION['bolson']); 
$productos_en_bolson = $_SESSION['bolson'][$id_puesto];
$ids_productos = array_keys($productos_en_bolson);

$stmt_puesto = $pdo->prepare("SELECT * FROM locales_puestos WHERE id = ?");
$stmt_puesto->execute([$id_puesto]);
$puesto = $stmt_puesto->fetch();

// Obtener items
$in = str_repeat('?,', count($ids_productos) - 1) . '?';
$stmt_items = $pdo->prepare("SELECT * FROM productos WHERE id IN ($in)");
$stmt_items->execute($ids_productos);
$items = $stmt_items->fetchAll();

$subtotal = 0;
foreach($items as $it) {
    $subtotal += ($it['precio'] * $productos_en_bolson[$it['id']]);
}

$aplica_desc = (count($items) >= 3);
$descuento_monto = $aplica_desc ? ($subtotal * 0.10) : 0;
$total_final = $subtotal - $descuento_monto;
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="ticket-feria p-4 p-md-5 shadow-lg" style="background: #fff; border: 2px dashed #6366f1; border-radius: 30px;">
                
                <div class="text-center mb-4">
                    <img src="uploads/locales/<?= $puesto['logo'] ?>" class="rounded-circle border mb-2" width="80" height="80" style="object-fit: cover;">
                    <h4 class="fw-bold mb-0 text-uppercase"><?= $puesto['nombre_fantasia'] ?></h4>
                    <p class="text-muted small">Resumen de Reserva</p>
                </div>

                <div class="user-info mb-4 text-center p-2 rounded-4 bg-light border">
                    <span class="text-primary small fw-bold">CLIENTE: <?= htmlspecialchars($nombre_cliente) ?></span>
                </div>

                <div class="items-list mb-4">
                    <?php foreach($items as $it): $cant = $productos_en_bolson[$it['id']]; ?>
                    <div class="d-flex align-items-center mb-3">
                        <img src="uploads/productos/<?= $it['imagen'] ?>" class="rounded border" width="45" height="45" style="object-fit: cover;">
                        <div class="ms-3 flex-grow-1">
                            <h6 class="mb-0 fw-bold small"><?= $it['nombre'] ?></h6>
                            <small class="text-muted"><?= $cant ?>x $<?= number_format($it['precio'], 0) ?></small>
                        </div>
                        <span class="fw-bold small">$<?= number_format($it['precio'] * $cant, 0) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="summary bg-primary text-white p-3 rounded-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">TOTAL:</h5>
                    <h4 class="fw-bold mb-0">$<?= number_format($total_final, 0) ?></h4>
                </div>

                <button id="btnFinalizar" onclick="finalizarPedido()" class="btn btn-success btn-lg w-100 rounded-pill py-3 mt-4 fw-bold shadow border-0">
                    CERRAR TRATO <i class="fab fa-whatsapp ms-2"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function finalizarPedido() {
    const btn = document.getElementById('btnFinalizar');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> PROCESANDO...';

    const datos = {
        id_puesto: <?= $id_puesto ?>,
        total: <?= $total_final ?>,
        nombre_cliente: '<?= addslashes($nombre_cliente) ?>'
    };

    $.ajax({
        url: 'ajax/registrar_pedido_final.php',
        method: 'POST',
        data: datos,
        success: function(res) {
            if(res.status === 'success') {
                // Usamos saltos de línea %0A para WhatsApp y emojis seguros
                let msj = "*🤝 NUEVO PEDIDO - FERIA PRO*%0A";
                msj += "============================%0A";
                msj += "*👤 Cliente:* <?= addslashes($nombre_cliente) ?>%0A";
                msj += "*🏠 Puesto:* <?= addslashes($puesto['nombre_fantasia']) ?>%0A";
                msj += "*💰 Total:* $<?= number_format($total_final, 0, ',', '.') ?>%0A";
                msj += "*🔑 TOKEN:* " + res.token + "%0A";
                msj += "============================%0A";
                msj += "_Pedido validado automáticamente_";

                const urlWA = `https://wa.me/<?= $puesto['telefono'] ?>?text=${msj}`;
                
                window.open(urlWA, '_blank');
                
                // Pequeño delay para que el navegador no bloquee la redirección
                setTimeout(() => {
                    window.location.href = 'pedido_exitoso.php?token=' + res.token;
                }, 800);
            } else {
                alert("Error: " + res.msg);
                btn.disabled = false;
                btn.innerHTML = 'CERRAR TRATO <i class="fab fa-whatsapp ms-2"></i>';
            }
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>