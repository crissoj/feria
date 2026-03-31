<?php
require_once 'config.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'includes/header.php';
?>
<div class="container mt-5">
    <div class="glass-card p-5 text-center">
        <i class="fas fa-envelope-open text-muted display-1 mb-4"></i>
        <h3>Bandeja de Entrada</h3>
        <p class="text-muted">Próximamente podrás chatear con los feriantes directamente desde aquí.</p>
        <a href="index.php" class="btn btn-primary rounded-pill px-4">Volver al Inicio</a>
    </div>
</div>
<?php include 'includes/footer.php'; ?>