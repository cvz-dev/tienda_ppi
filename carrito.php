<?php
    include "includes/sesion.php";

    if (!isset($_SESSION['id_usuario'])) {
        header("Location: login.php");
        exit;
    }

    include "includes/conexion.php";

    $id_usuario = $_SESSION['id_usuario'];

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $accion = $_POST['accion'] ?? "";
        $id_carrito = (int) ($_POST['id_carrito'] ?? 0);
        $aviso = "";

        if ($accion == "eliminar") {
            $stmt = mysqli_prepare($con, "DELETE FROM carrito WHERE id_carrito = ? AND id_usuario = ?;");
            mysqli_stmt_bind_param($stmt, "ii", $id_carrito, $id_usuario);
            mysqli_stmt_execute($stmt);
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $aviso = "eliminado";
            }
            mysqli_stmt_close($stmt);
        } elseif ($accion == "actualizar") {
            $cantidad = trim($_POST['cantidad'] ?? "");

            $sql = "SELECT p.cantidad_almacen
                    FROM carrito c
                    INNER JOIN productos p ON p.id_producto = c.id_producto
                    WHERE c.id_carrito = ? AND c.id_usuario = ?;";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "ii", $id_carrito, $id_usuario);
            mysqli_stmt_execute($stmt);
            $resultado = mysqli_stmt_get_result($stmt);
            $renglon = mysqli_fetch_array($resultado);
            mysqli_stmt_close($stmt);

            if ($renglon) {
                if (!preg_match("/^[0-9]{1,6}$/", $cantidad) || $cantidad < 1) {
                    $aviso = "cantidad";
                } elseif ($cantidad > $renglon['cantidad_almacen']) {
                    $aviso = "existencias";
                } else {
                    $stmt = mysqli_prepare($con, "UPDATE carrito SET cantidad = ? WHERE id_carrito = ? AND id_usuario = ?;");
                    mysqli_stmt_bind_param($stmt, "iii", $cantidad, $id_carrito, $id_usuario);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                    $aviso = "actualizado";
                }
            }
        }

        mysqli_close($con);
        header("Location: carrito.php?aviso=" . $aviso);
        exit;
    }

    $sql = "SELECT c.id_carrito, c.cantidad, p.id_producto, p.nombre, p.foto, p.precio, p.cantidad_almacen
            FROM carrito c
            INNER JOIN productos p ON p.id_producto = c.id_producto
            WHERE c.id_usuario = ?
            ORDER BY c.id_carrito;";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_usuario);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    $renglones = array();
    $piezas = 0;
    $total = 0;
    $sin_existencias = false;

    while ($row = mysqli_fetch_array($resultado)) {
        $renglones[] = $row;
        $piezas += $row['cantidad'];
        $total += $row['precio'] * $row['cantidad'];
        if ($row['cantidad'] > $row['cantidad_almacen']) {
            $sin_existencias = true;
        }
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    $aviso = $_GET['aviso'] ?? "";

    $titulo = "Carrito";
    $pagina = "carrito";
    include "includes/header.php";
?>

    <main class="container py-5">
        <p class="etiqueta mb-1">Tu compra</p>
        <h1 class="mb-4">Carrito</h1>

        <?php if ($aviso == "actualizado") { ?>
            <div class="alert alert-success">La cantidad se actualizó.</div>
        <?php } elseif ($aviso == "eliminado") { ?>
            <div class="alert alert-success">El producto se eliminó de tu carrito.</div>
        <?php } elseif ($aviso == "existencias") { ?>
            <div class="alert alert-danger">No hay suficientes piezas en almacén para esa cantidad.</div>
        <?php } elseif ($aviso == "cantidad") { ?>
            <div class="alert alert-danger">La cantidad debe ser un número entero mayor a 0.</div>
        <?php } elseif ($aviso == "sin_existencias") { ?>
            <div class="alert alert-danger">No se hizo la compra porque algún producto ya no tiene suficientes existencias.</div>
        <?php } elseif ($aviso == "error_compra") { ?>
            <div class="alert alert-danger">No se pudo finalizar la compra. Intenta de nuevo.</div>
        <?php } ?>

        <?php if (count($renglones) == 0) { ?>
            <div class="tarjeta p-5 text-center">
                <h2 class="h4">Tu carrito está vacío</h2>
                <p class="mb-4">Agrega productos desde el catálogo.</p>
                <a class="btn btn-musgo" href="catalogo.php">Ver catálogo</a>
            </div>
        <?php } else { ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <?php foreach ($renglones as $renglon) { ?>
                        <div class="tarjeta p-3 mb-3">
                            <div class="row g-3 align-items-center">
                                <div class="col-3 col-md-2">
                                    <img src="<?php echo htmlspecialchars($renglon['foto']); ?>" class="carrito-foto" alt="<?php echo htmlspecialchars($renglon['nombre']); ?>">
                                </div>

                                <div class="col-9 col-md-4">
                                    <h2 class="producto-nombre mb-1">
                                        <a class="enlace-simple" href="producto.php?id=<?php echo $renglon['id_producto']; ?>"><?php echo htmlspecialchars($renglon['nombre']); ?></a>
                                    </h2>
                                    <p class="mb-0">$<?php echo number_format($renglon['precio'], 2); ?> c/u</p>
                                </div>

                                <div class="col-7 col-md-4">
                                    <form action="carrito.php" method="post">
                                        <input type="hidden" name="accion" value="actualizar">
                                        <input type="hidden" name="id_carrito" value="<?php echo $renglon['id_carrito']; ?>">
                                        <label class="visually-hidden" for="cantidad_<?php echo $renglon['id_carrito']; ?>">Cantidad</label>
                                        <div class="input-group">
                                            <input class="form-control" type="number" id="cantidad_<?php echo $renglon['id_carrito']; ?>" name="cantidad" value="<?php echo $renglon['cantidad']; ?>" min="1" max="<?php echo $renglon['cantidad_almacen']; ?>" step="1" required>
                                            <button class="btn btn-outline-carbon" type="submit">Actualizar</button>
                                        </div>
                                    </form>
                                </div>

                                <div class="col-5 col-md-2 text-end">
                                    <p class="producto-precio mb-1">$<?php echo number_format($renglon['precio'] * $renglon['cantidad'], 2); ?></p>
                                    <form action="carrito.php" method="post">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id_carrito" value="<?php echo $renglon['id_carrito']; ?>">
                                        <button class="btn btn-link btn-sm text-danger p-0" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </div>

                            <?php if ($renglon['cantidad_almacen'] == 0) { ?>
                                <div class="alert alert-warning mt-3 mb-0">Este producto está agotado. Elimínalo para continuar.</div>
                            <?php } elseif ($renglon['cantidad'] > $renglon['cantidad_almacen']) { ?>
                                <div class="alert alert-warning mt-3 mb-0">Solo quedan <?php echo $renglon['cantidad_almacen']; ?> piezas. Actualiza la cantidad.</div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>

                <div class="col-lg-4">
                    <div class="tarjeta p-4">
                        <h2 class="h4">Resumen</h2>
                        <p class="mb-2">Piezas: <?php echo $piezas; ?></p>
                        <p class="detalle-precio mb-3">Total: $<?php echo number_format($total, 2); ?> MXN</p>

                        <?php if ($sin_existencias) { ?>
                            <p class="text-danger">Revisa los productos sin existencias suficientes.</p>
                        <?php } ?>

                        <form action="finalizar_compra.php" method="post">
                            <button type="submit" class="btn btn-musgo btn-lg w-100" <?php if ($sin_existencias) echo "disabled"; ?>>Finalizar compra</button>
                        </form>
                        <a class="enlace-simple d-block text-center mt-3" href="catalogo.php">Seguir comprando</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </main>

<?php include "includes/footer.php"; ?>
