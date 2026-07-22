<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "sistema_fox"; // <--- ASEGÚRATE DE QUE DIGA EXACTAMENTE ESTO

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>