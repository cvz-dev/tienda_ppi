<?php
    include "includes/sesion.php";

    if (!isset($_SESSION['id_usuario'])) {
        header("Location: login.php");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] != "POST") {
        header("Location: catalogo.php");
        exit;
    }

    $id_usuario = $_SESSION['id_usuario'];
    $id_producto = (int) ($_POST['id_producto'] ?? 0);
    $cantidad = trim($_POST['cantidad'] ?? "");

    include "includes/conexion.php";

    $sql = "SELECT p.cantidad_almacen, COALESCE(c.cantidad, 0) AS en_carrito
            FROM productos p
            LEFT JOIN carrito c ON c.id_producto = p.id_producto AND c.id_usuario = ?
            WHERE p.id_producto = ?;";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id_usuario, $id_producto);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $producto = mysqli_fetch_array($resultado);
    mysqli_stmt_close($stmt);

    if (!$producto) {
        mysqli_close($con);
        header("Location: catalogo.php");
        exit;
    }

    if (!preg_match("/^[0-9]{1,6}$/", $cantidad) || $cantidad < 1) {
        $aviso = "cantidad";
    } elseif ($cantidad > $producto['cantidad_almacen'] - $producto['en_carrito']) {
        $aviso = "existencias";
    } else {
        $sql = "INSERT INTO carrito (id_usuario, id_producto, cantidad) VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE cantidad = cantidad + ?;";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "iiii", $id_usuario, $id_producto, $cantidad, $cantidad);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $aviso = "agregado";
    }

    mysqli_close($con);

    header("Location: producto.php?id=" . $id_producto . "&carrito=" . $aviso);
    exit;
?>
