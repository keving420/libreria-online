<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = $_POST['id_usuario'];
    $id_libro = $_POST['id_libro'];
    $cantidad = $_POST['cantidad'];

    // Obtener precio del libro
    $consulta = "SELECT precio FROM libros WHERE id = $id_libro";
    $resultado = $conn->query($consulta);

    if ($resultado->num_rows > 0) {
        $row = $resultado->fetch_assoc();
        $precio = $row['precio'];
        $total = $precio * $cantidad;

        // Insertar en carrito
        $sql = "INSERT INTO carrito (id_usuario, id_libro, cantidad, monto_total)
                VALUES ($id_usuario, $id_libro, $cantidad, $total)";

        if ($conn->query($sql) === TRUE) {
            echo "Producto agregado al carrito correctamente.";
        } else {
            echo "Error al agregar al carrito: " . $conn->error;
        }
    } else {
        echo "Libro no encontrado.";
    }
}
?>
