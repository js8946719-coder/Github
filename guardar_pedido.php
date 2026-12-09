<?php
// Conexión a la base de datos
$servidor = "localhost";
$usuario = "root";
$contraseña = "";
$miraculos_cafe = "miraculos_cafe";

$conexion = mysqli_connect($servidor, $usuario, $contraseña, $miraculos_cafe);

if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}

// Recibir los datos del formulario
$total = $_POST['total'];

// Recibir cantidades de cada producto
$pan_dulce = $_POST['pan_dulce'];
$concha = $_POST['concha'];
$cuernito = $_POST['cuernito'];
$oreja = $_POST['oreja'];
$bolillo = $_POST['bolillo'];
$donita = $_POST['donita'];

$mocca = $_POST['mocca'];
$cappuccino = $_POST['cappuccino'];
$espresso = $_POST['espresso'];
$macchiato = $_POST['macchiato'];
$latte = $_POST['latte'];

$pay_limon = $_POST['pay_limon'];
$pastel_chocolate = $_POST['pastel_chocolate'];
$helado_vainilla = $_POST['helado_vainilla'];
$frappe = $_POST['frappe'];
$pastel_3leche = $_POST['pastel_3leche'];
$flan = $_POST['flan'];

$iced_latte = $_POST['iced_latte'];
$smoothies = $_POST['smoothies'];
$frappuccino = $_POST['frappuccino'];
$soda_italiana = $_POST['soda_italiana'];
$cold_brew = $_POST['cold_brew'];
$granizados = $_POST['granizados'];

$panquesito_chocolate = $_POST['panquesito_chocolate'];
$coctel_frutas = $_POST['coctel_frutas'];
$pizza_hawaiana = $_POST['pizza_hawaiana'];
$papas_francesa = $_POST['papas_francesa'];
$boneless = $_POST['boneless'];
$palomitas = $_POST['palomitas'];

$desayuno_energetico = $_POST['desayuno_energetico'];
$almuerzo_rapido = $_POST['almuerzo_rapido'];
$snack_estudiantil = $_POST['snack_estudiantil'];
$combo_premium = $_POST['combo_premium'];

// Insertar en la base de datos
$sql = "INSERT INTO pedidos (total, fecha) VALUES ('$total', NOW())";

if (mysqli_query($conexion, $sql)) {
    echo "<script>alert('✅ Pedido guardado correctamente!'); window.location='menu.html';</script>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conexion);
}

mysqli_close($conexion);
?>