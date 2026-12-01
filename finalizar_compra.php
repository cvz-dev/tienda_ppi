<?php
    include "includes/sesion.php";

    if (!isset($_SESSION['id_usuario'])) {
        header("Location: login.php");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] != "POST") {
        header("Location: carrito.php");
        exit;
    }

    include "includes/conexion.php";

    $id_usuario = $_SESSION['id_usuario'];
    $aviso = "";

    mysqli_begin_transaction($con);
    try {
        $sql = "SELECT c.id_carrito, c.id_producto, c.cantidad, p.precio
                FROM carrito c
                INNER JOIN productos p ON p.id_producto = c.id_producto
                WHERE c.id_usuario = ?
                ORDER BY c.id_producto
                FOR UPDATE;";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id_usuario);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $renglones = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);

        date_default_timezone_set("America/Mexico_City");
        $fecha = date("Y-m-d H:i:s");

        $descontar = mysqli_prepare($con, "UPDATE productos SET cantidad_almacen = cantidad_almacen - ? WHERE id_producto = ? AND cantidad_almacen >= ?;");
        $guardar = mysqli_prepare($con, "INSERT INTO historial_compras (id_usuario, id_producto, cantidad, precio_unitario, fecha_compra) VALUES (?, ?, ?, ?, ?);");
        $quitar = mysqli_prepare($con, "DELETE FROM carrito WHERE id_carrito = ?;");

        foreach ($renglones as $renglon) {
            mysqli_stmt_bind_param($descontar, "iii", $renglon['cantidad'], $renglon['id_producto'], $renglon['cantidad']);
            mysqli_stmt_execute($descontar);
            if (mysqli_stmt_affected_rows($descontar) != 1) {
                $aviso = "sin_existencias";
                break;
            }

            mysqli_stmt_bind_param($guardar, "iiiss", $id_usuario, $renglon['id_producto'], $renglon['cantidad'], $renglon['precio'], $fecha);
            mysqli_stmt_execute($guardar);

            mysqli_stmt_bind_param($quitar, "i", $renglon['id_carrito']);
            mysqli_stmt_execute($quitar);
        }

        mysqli_stmt_close($descontar);
        mysqli_stmt_close($guardar);
        mysqli_stmt_close($quitar);

        if (count($renglones) == 0 || $aviso != "") {
            mysqli_rollback($con);
        } else {
            mysqli_commit($con);
            $_SESSION['ultima_compra'] = $fecha;
            $aviso = "comprado";
        }
    } catch (mysqli_sql_exception $e) {
        mysqli_rollback($con);
        $aviso = "error_compra";
    }

    mysqli_close($con);

    if ($aviso == "comprado") {
        header("Location: compra_realizada.php");
    } else {
        header("Location: carrito.php?aviso=" . $aviso);
    }
    exit;
?>
