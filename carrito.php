<?php
include 'conexion.php';
session_start();


// Proteger acceso si no ha iniciado sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Agregar libro al carrito
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['titulo'], $_POST['precio'])) {
    $libro = [
        'titulo' => htmlspecialchars($_POST['titulo']),
        'precio' => floatval($_POST['precio'])
    ];
    $_SESSION['carrito'][] = $libro;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de Compras</title>
</head>
<body>
    <h1>Bienvenido, <?php echo $_SESSION['usuario']; ?> | <a href="logout.php">Cerrar sesión</a></h1>

    <h2>Agregar Libro</h2>
    <form method="POST">
        <input type="text" name="titulo" placeholder="Título del libro" required>
        <input type="number" name="precio" step="0.01" placeholder="Precio" required>
        <button type="submit">Agregar al carrito</button>
    </form>

    <h2>Carrito de Compras</h2>
    <?php if (!empty($_SESSION['carrito'])): ?>
        <ul>
            <?php foreach ($_SESSION['carrito'] as $item): ?>
                <li><?php echo $item['titulo']; ?> - $<?php echo number_format($item['precio'], 2); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>El carrito está vacío.</p>
    <?php endif; ?>
</body>
</html>
