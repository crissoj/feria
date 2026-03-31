<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['carrito'])) {
    $lat = $_POST['lat'];
    $lng = $_POST['lng'];
    $refs = limpiar($_POST['referencias']);
    $user_id = $_SESSION['user_id'];

    $ids = array_keys($_SESSION['carrito']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, id_puesto, precio FROM productos WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $prods = $stmt->fetchAll();

    // Agrupar por local para generar un pedido por cada uno
    $por_local = [];
    foreach($prods as $p) {
        $por_local[$p['id_puesto']][] = $p;
    }

    $tokens_generados = [];

    $pdo->beginTransaction();
    try {
        foreach($por_local as $id_puesto => $items) {
            $total_puesto = 0;
            $token = generarTokenPedido();
            
            foreach($items as $item) {
                $total_puesto += $item['precio'] * $_SESSION['carrito'][$item['id']];
                // Restar stock
                $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?")
                    ->execute([$_SESSION['carrito'][$item['id']], $item['id']]);
            }

            // Insertar Pedido
            $stmt_ins = $pdo->prepare("INSERT INTO pedidos (usuario_id, id_puesto, total, token_seguridad, lat, lng, direccion_anotaciones) 
                                     VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt_ins->execute([$user_id, $id_puesto, $total_puesto, $token, $lat, $lng, $refs]);
            
            // Registrar en el Feed Social (Sin revelar datos privados)
            $pdo->prepare("INSERT INTO social_feed (tipo_accion, usuario_id, referencia_id) VALUES ('compra', ?, ?)")
                ->execute([$user_id, $id_puesto]);
                
            $tokens_generados[] = ['local' => $id_puesto, 'token' => $token];
        }

        $pdo->commit();
        unset($_SESSION['carrito']);
        header("Location: pedido_exitoso.php?t=" . count($tokens_generados));
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Error al procesar el pedido: " . $e->getMessage());
    }
}