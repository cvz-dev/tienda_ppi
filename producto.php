<?php
    include "includes/sesion.php";

    $producto = null;

    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];

        include "includes/conexion.php";

        $id_usuario = $_SESSION['id_usuario'] ?? 0;

        $sql = "SELECT p.nombre, p.descripcion, p.foto, p.precio, p.cantidad_almacen, p.fabricante, p.origen,
                       COALESCE(c.cantidad, 0) AS en_carrito
                FROM productos p
                LEFT JOIN carrito c ON c.id_producto = p.id_producto AND c.id_usuario = ?
                WHERE p.id_producto = ?;";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $id_usuario, $id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $producto = mysqli_fetch_array($resultado);

        mysqli_stmt_close($stmt);
        mysqli_close($con);
    }

    if ($producto) {
        $titulo = $producto['nombre'];
    } else {
        http_response_code(404);
        $titulo = "Producto no encontrado";
    }

    $pagina = "catalogo";
    include "includes/header.php";
?>

    <main class="container py-5">
        <a class="enlace-simple d-inline-block mb-4" href="catalogo.php">&larr; Volver al catálogo</a>

        <?php if ($producto) { ?>
            <div class="row gx-4 gx-md-5 gy-4 gy-md-5">
                <div class="col-md-6">
                    <img src="<?php echo htmlspecialchars($producto['foto']); ?>" class="detalle-foto tarjeta" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                </div>

                <div class="col-md-6">
                    <p class="producto-fabricante mb-1"><?php echo htmlspecialchars($producto['fabricante']); ?></p>
                    <h1 class="detalle-nombre"><?php echo htmlspecialchars($producto['nombre']); ?></h1>
                    <p class="detalle-precio my-3">$<?php echo number_format($producto['precio'], 2); ?> MXN</p>

                    <?php if ($producto['cantidad_almacen'] > 0) { ?>
                        <span class="badge badge-disponible"><?php echo $producto['cantidad_almacen']; ?> disponibles</span>
                    <?php } else { ?>
                        <span class="badge badge-agotado">Agotado</span>
                    <?php } ?>

                    <p class="mt-4"><?php echo htmlspecialchars($producto['descripcion']); ?></p>

                    <table class="table detalle-ficha mt-4">
                        <tr>
                            <th>Fabricante</th>
                            <td><?php echo htmlspecialchars($producto['fabricante']); ?></td>
                        </tr>
                        <tr>
                            <th>Origen</th>
                            <td><?php echo htmlspecialchars($producto['origen']); ?></td>
                        </tr>
                        <tr>
                            <th>En almacén</th>
                            <td><?php echo $producto['cantidad_almacen']; ?> piezas</td>
                        </tr>
                    </table>

                    <?php
                        $aviso = $_GET['carrito'] ?? "";
                        $por_agregar = $producto['cantidad_almacen'] - $producto['en_carrito'];
                    ?>

                    <?php if ($aviso == "agregado") { ?>
                        <div class="alert alert-success">El producto se agregó a tu carrito. <a class="alert-link" href="carrito.php">Ver carrito</a></div>
                    <?php } elseif ($aviso == "existencias") { ?>
                        <div class="alert alert-danger">No hay suficientes piezas en almacén para esa cantidad.</div>
                    <?php } elseif ($aviso == "cantidad") { ?>
                        <div class="alert alert-danger">La cantidad debe ser un número entero mayor a 0.</div>
                    <?php } ?>

                    <?php if ($producto['en_carrito'] > 0) { ?>
                        <p>Ya tienes <strong><?php echo $producto['en_carrito']; ?></strong> en tu carrito.</p>
                    <?php } ?>

                    <?php if ($producto['cantidad_almacen'] == 0) { ?>
                        <button type="button" class="btn btn-musgo btn-lg w-100" disabled>Agotado</button>
                    <?php } elseif (!isset($_SESSION['id_usuario'])) { ?>
                        <a class="btn btn-musgo btn-lg w-100" href="login.php">Inicia sesión para comprar</a>
                    <?php } elseif ($por_agregar <= 0) { ?>
                        <button type="button" class="btn btn-musgo btn-lg w-100" disabled>No quedan más piezas por agregar</button>
                    <?php } else { ?>
                        <form class="row g-2 align-items-end" action="agregar_carrito.php" method="post">
                            <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                            <div class="col-4 col-sm-3">
                                <label class="form-label" for="cantidad">Cantidad</label>
                                <input class="form-control form-control-lg" type="number" id="cantidad" name="cantidad" value="1" min="1" max="<?php echo $por_agregar; ?>" step="1" required>
                            </div>
                            <div class="col-8 col-sm-9">
                                <button type="submit" class="btn btn-musgo btn-lg w-100">Agregar al carrito</button>
                            </div>
                        </form>
                    <?php } ?>
                </div>
            </div>
        <?php } else { ?>
            <div class="tarjeta p-5 text-center">
                <h1>Producto no encontrado</h1>
                <p class="mb-4">El producto que buscas no existe o ya no está disponible.</p>
                <a class="btn btn-musgo" href="catalogo.php">Ir al catálogo</a>
            </div>
        <?php } ?>
    </main>

<?php include "includes/footer.php"; ?>
