<?php
// CONEXIÓN EXACTA A TU BASE DE DATOS
$conex = mysqli_connect("127.0.0.1", "root", "", "miraculos_cafe");

// VERIFICAR CONEXIÓN
if (!$conex) {
    die("❌ ERROR DE CONEXIÓN: " . mysqli_connect_error());
}

// CUANDO ENVÍES EL FORMULARIO
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // RECIBIR LOS DATOS DEL FORMULARIO
    $usuario = $_POST['correo'];
    $contrasena = $_POST['contrasena'];

    // VALIDAR QUE NO ESTÉN VACÍOS
    if ($usuario != "" && $contrasena != "") {

        // ✅ AQUÍ SE GUARDAN LOS DATOS EN TU TABLA cliente
        $sql = "INSERT INTO cliente (usuario, contrasena) VALUES ('$usuario', '$contrasena')";

        if (mysqli_query($conex, $sql)) {
            // ✅ GUARDADO → TE MANDA DIRECTO A menu.html
            header("Location: menu.html");
            exit;
        } else {
            echo "❌ ERROR AL GUARDAR: " . mysqli_error($conex);
        }
    } else {
        echo "⚠️ LLENA TODOS LOS CAMPOS";
    }
}

// CERRAR CONEXIÓN
mysqli_close($conex);
?>