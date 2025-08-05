<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $contrasena = password_hash($_POST["contrasena"], PASSWORD_DEFAULT); 

    
    echo "Usuario registrado:<br>";
    echo "Nombre: $nombre<br>";
    echo "Correo: $correo<br>";
    // La contraseña no se muestra por seguridad
}
?>
