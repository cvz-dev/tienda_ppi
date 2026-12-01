<?php
    include "includes/sesion.php";

    if (!isset($_SESSION['id_usuario'])) {
        header("Location: login.php");
        exit;
    }

    if (!isset($_SESSION['ultima_compra'])) {
        header("Location: carrito.php");
        exit;
    }

    include "includes/conexion.php";

    $id_usuario = $_SESSION['id_usuario'];
    $fecha = $_SESSION['ultima_compra'];

    $sql = "SELECT h.cantidad, h.precio_unitario, p.nombre
            FROM historial_compras h
            INNER JOIN productos p ON p.id_producto = h.id_producto
            WHERE h.id_usuario = ? AND h.fecha_compra = ?
            ORDER BY h.id_compra;";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "is", $id_usuario, $fecha);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $renglones = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    $sql = "SELECT u.numero_tarjeta, d.calle, d.numero_exterior, d.numero_interior, d.colonia, d.codigo_postal, d.ciudad, d.estado
            FROM usuarios u
            LEFT JOIN direcciones d ON d.id_usuario = u.id_usuario
            WHERE u.id_usuario = ?;";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_usuario);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $usuario = mysqli_fetch_array($resultado);
    mysqli_stmt_close($stmt);
    mysqli_close($con);

    if (count($renglones) == 0 || !$usuario) {
        header("Location: carrito.php");
        exit;
    }

    $total = 0;
    foreach ($renglones as $renglon) {
        $total += $renglon['precio_unitario'] * $renglon['cantidad'];
    }

    $titulo = "Compra realizada";
    $pagina = "carrito";
    include "includes/header.php";
?>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <p class="etiqueta mb-1">Compra realizada</p>
                <h1>¡Gracias por tu compra, <?php echo htmlspecialchars($_SESSION['nombre']); ?>!</h1>
                <p class="mb-4">Fecha: <?php echo date("d/m/Y H:i", strtotime($fecha)); ?></p>

                <div class="tarjeta p-3 table-responsive mb-4">
                    <table class="table table-sm align-middle detalle-compra mb-0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-end">Cantidad</th>
                                <th class="text-end d-none d-sm-table-cell">Precio</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($renglones as $renglon) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($renglon['nombre']); ?></td>
                                    <td class="text-end"><?php echo $renglon['cantidad']; ?></td>
                                    <td class="text-end text-nowrap d-none d-sm-table-cell">$<?php echo number_format($renglon['precio_unitario'], 2); ?></td>
                                    <td class="text-end text-nowrap">$<?php echo number_format($renglon['precio_unitario'] * $renglon['cantidad'], 2); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <p class="detalle-precio text-end mt-3 mb-0">Total: $<?php echo number_format($total, 2); ?> MXN</p>
                </div>

                <div class="tarjeta p-4 mb-4">
                    <h2 class="h5">Pago y envío</h2>
                    <p class="mb-2">Tarjeta: •••• <?php echo substr($usuario['numero_tarjeta'], -4); ?></p>
                    <?php if ($usuario['calle']) { ?>
                        <p class="mb-0">
                            <?php
                                echo htmlspecialchars($usuario['calle']) . " " . htmlspecialchars($usuario['numero_exterior']);
                                if ($usuario['numero_interior']) {
                                    echo ", int. " . htmlspecialchars($usuario['numero_interior']);
                                }
                                echo ", " . htmlspecialchars($usuario['colonia']) . ", C.P. " . htmlspecialchars($usuario['codigo_postal']);
                                echo ", " . htmlspecialchars($usuario['ciudad']) . ", " . htmlspecialchars($usuario['estado']);
                            ?>
                        </p>
                    <?php } ?>
                </div>

                <a class="btn btn-musgo" href="catalogo.php">Seguir comprando</a>
                <a class="btn btn-outline-carbon ms-2" href="cuenta.php#compras">Ver mis compras</a>
            </div>
        </div>
    </main>

<?php include "includes/footer.php"; ?>
