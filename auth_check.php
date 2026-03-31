<?php
require_once 'config.php';

function permitirSolo($roles_permitidos) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "login.php");
        exit();
    }
    
    if (!in_array($_SESSION['rol'], $roles_permitidos)) {
        // Si intenta entrar a un área prohibida, destruimos sesión por seguridad
        session_destroy();
        header("Location: " . BASE_URL . "login.php?error=acceso_denegado");
        exit();
    }
}
