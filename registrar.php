<?php
include('conexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];

    if (empty($nombre) || empty($correo) || empty($contrasena)) {
        echo "<script>alert('Todos los campos son obligatorios'); window.history.back();</script>";
        exit;
    }

    if (strlen($contrasena) < 6) {
        echo "<script>alert('La contraseña debe tener al menos 6 caracteres'); window.history.back();</script>";
        exit;
    }

    // Encriptar contraseña antes de guardarla
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);

    // Insertar datos
    $sql = "INSERT INTO usuarios (nombre, correo, contrasena) VALUES ('$nombre', '$correo', '$hash')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registro exitoso. Bienvenido $nombre'); window.location.href='login.html';</script>";
    } else {
        if (str_contains($conn->error, "Duplicate entry")) {
            echo "<script>alert('El correo ya está registrado'); window.history.back();</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }

    $conn->close();
}
?>
