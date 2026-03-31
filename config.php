<?php
session_start();

// Definimos la ruta raíz para que no fallen los enlaces en subcarpetas
define('BASE_URL', ''); 

// Importamos la conexión y las funciones globales
require_once 'includes/db.php';
require_once 'includes/funciones.php';

// Configuración de zona horaria para Argentina
date_default_timezone_set('America/Argentina/Buenos_Aires');