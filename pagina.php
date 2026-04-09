<?php
// Ya no necesitas session_start() si solo vas a mostrar los datos del post
$nombre = "";
$email = "";
$telefono = "";
$solicitud = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Leemos directamente de $_POST, que es donde viaja la info del formulario
    $nombre = $_POST["nombre"] ?? "No definido";
    $email = $_POST['email'] ?? "No definido";
    $telefono = $_POST['telefono'] ?? "No definido";
    $solicitud = $_POST['solicitud'] ?? "No definido";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h1>Hola, <?php echo htmlspecialchars($nombre); ?></h1>
    
    <p>
        <?php 
            echo "Email: " . htmlspecialchars($email) . "<br>";
            echo "Teléfono: " . htmlspecialchars($telefono) . "<br>";
            echo "Solicitud: " . htmlspecialchars($solicitud);
        ?>
    </p>
</body>
</html>
