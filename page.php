<?php
require_once 'config.php';
$slug = $_GET['s'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM paginas WHERE slug = ?");
$stmt->execute([$slug]);
$pagina = $stmt->fetch();

if(!$pagina) { header("Location: index.php"); exit(); }

include 'includes/header.php';
?>
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="glass-card p-5 animate__animated animate__fadeIn">
                <h1 class="fw-bold text-primary mb-4"><?= $pagina['titulo'] ?></h1>
                <hr>
                <div class="contenido-cms mt-4">
                    <?= $pagina['contenido'] ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>