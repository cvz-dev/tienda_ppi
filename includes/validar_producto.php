<?php
    $nombre = trim($_POST['nombre'] ?? "");
    $descripcion = trim($_POST['descripcion'] ?? "");
    $precio = trim($_POST['precio'] ?? "");
    $cantidad_almacen = trim($_POST['cantidad_almacen'] ?? "");
    $fabricante = trim($_POST['fabricante'] ?? "");
    $origen = trim($_POST['origen'] ?? "");

    if ($nombre == "" || $descripcion == "" || $fabricante == "" || $origen == "") {
        $errores[] = "Llena todos los campos obligatorios.";
    }
    if (mb_strlen($nombre) > 150 || mb_strlen($descripcion) > 2000 || mb_strlen($fabricante) > 100 || mb_strlen($origen) > 100) {
        $errores[] = "Alguno de los textos es demasiado largo.";
    }
    if (!preg_match("/^[0-9]{1,8}(\.[0-9]{1,2})?$/", $precio) || $precio <= 0) {
        $errores[] = "El precio debe ser mayor a 0, con máximo 2 decimales.";
    }
    if (!preg_match("/^[0-9]{1,6}$/", $cantidad_almacen)) {
        $errores[] = "La cantidad en almacén debe ser un número entero de 0 a 999999.";
    }
?>
