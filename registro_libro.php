<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST["titulo"];
    $autor = $_POST["autor"];
    $anio = $_POST["anio"];

    
    echo "Libro registrado:<br>";
    echo "Título: $titulo<br>";
    echo "Autor: $autor<br>";
    echo "Año: $anio<br>";
}
?>
