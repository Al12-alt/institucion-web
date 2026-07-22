<?php
include 'conexion.php';

// Recibir datos
$nombres = $_POST['nombres'];
$apellidos = $_POST['apellidos'];
$email = $_POST['email'];
$password = $_POST['password'];

// Insertar en la base de datos
$sql = "INSERT INTO usuarios (nombres, apellidos, email, password) VALUES ('$nombres', '$apellidos', '$email', '$password')";

if (mysqli_query($conexion, $sql)) {
    // ESTO ES LO MÁS IMPORTANTE:
    // Redirige de vuelta al index y le pasa la señal "exito"
    header("Location: index.php?registro=exito");
    exit(); 
} else {
    echo "Error al registrar: " . mysqli_error($conexion);
}
?>