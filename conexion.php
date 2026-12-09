<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "cafeteria_db";

// Crear conexión
$conn = new mysqli($servidor, $usuario, $contrasena, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// echo "✅ Conectado exitosamente";
?>