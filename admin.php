<?php
    include "includes/sesion.php";

    include "includes/solo_admin.php";

    include "includes/conexion.php";

    $sql = "SELECT id_producto, nombre, foto, precio, cantidad_almacen, fabricante, origen FROM productos ORDER BY id_producto;";
    $resultado = mysqli_query($con, $sql);

    $productos = array();
    $piezas = 0;
    $valor = 0;
    $agotados = 0;

    while ($row = mysqli_fetch_array($resultado)) {
        $productos[] = $row;
        $piezas += $row['cantidad_almacen'];
        $valor += $row['precio'] * $row['cantidad_almacen'];
        if ($row['cantidad_almacen'] == 0) {
            $agotados++;
        }
    }

    mysqli_close($con);

    $titulo = "Administrador";
    $pagina = "admin";
    include "includes/header.php";
?>

    <main class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <p class="etiqueta mb-1">Panel de administrador</p>
                <h1 class="mb-0">Inventario</h1>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-musgo" href="agregar_producto.php">Agregar producto</a>
                <a class="btn btn-outline-carbon" href="historial_compras.php">Historial de compras</a>
            </div>
        </div>

        <?php if (isset($_GET['agregado'])) { ?>
            <div class="alert alert-success">El producto se agregó correctamente.</div>
        <?php } ?>
        <?php if (isset($_GET['guardado'])) { ?>
            <div class="alert alert-success">Los cambios del producto se guardaron correctamente.</div>
        <?php } ?>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 mb-4">
            <div class="col">
                <div class="tarjeta p-3 h-100">
                    <p class="producto-fabricante mb-1">Productos</p>
                    <p class="detalle-precio mb-0"><?php echo count($productos); ?></p>
                </div>
            </div>
            <div class="col">
                <div class="tarjeta p-3 h-100">
                    <p class="producto-fabricante mb-1">Piezas en almacén</p>
                    <p class="detalle-precio mb-0"><?php echo number_format($piezas); ?></p>
                </div>
            </div>
            <div class="col">
                <div class="tarjeta p-3 h-100">
                    <p class="producto-fabricante mb-1">Valor del inventario</p>
                    <p class="detalle-precio mb-0">$<?php echo number_format($valor, 2); ?></p>
                </div>
            </div>
            <div class="col">
                <div class="tarjeta p-3 h-100">
                    <p class="producto-fabricante mb-1">Agotados</p>
                    <p class="detalle-precio mb-0"><?php echo $agotados; ?></p>
                </div>
            </div>
        </div>

        <!-- table-responsive permite desplazar la tabla de lado en pantallas chicas -->
        <div class="tarjeta p-3 table-responsive">
            <table class="table align-middle tabla-inventario mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Producto</th>
                        <th>Fabricante</th>
                        <th>Origen</th>
                        <th class="text-end">Precio</th>
                        <th class="text-end">En almacén</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($productos as $producto) {
                            echo "<tr>";
                            echo "<td>" . $producto['id_producto'] . "</td>";
                            echo "<td><img src='" . htmlspecialchars($producto['foto']) . "' class='inventario-foto' alt='" . htmlspecialchars($producto['nombre']) . "'></td>";
                            echo "<td><a class='enlace-simple' href='producto.php?id=" . $producto['id_producto'] . "'>" . htmlspecialchars($producto['nombre']) . "</a></td>";
                            echo "<td>" . htmlspecialchars($producto['fabricante']) . "</td>";
                            echo "<td>" . htmlspecialchars($producto['origen']) . "</td>";
                            echo "<td class='text-end text-nowrap'>$" . number_format($producto['precio'], 2) . "</td>";

                            if ($producto['cantidad_almacen'] > 0) {
                                echo "<td class='text-end'>" . $producto['cantidad_almacen'] . "</td>";
                            } else {
                                echo "<td class='text-end'><span class='badge badge-agotado'>Agotado</span></td>";
                            }

                            echo "<td class='text-end'><a class='btn btn-sm btn-outline-carbon' href='editar_producto.php?id=" . $producto['id_producto'] . "'>Editar</a></td>";
                            echo "</tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

<?php include "includes/footer.php"; ?>
