<?php
// Datos de conexión (ajusta según tu entorno)
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'viviendas';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}
?>
