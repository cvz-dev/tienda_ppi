<?php
    include "includes/sesion.php";

    include "includes/solo_admin.php";

    include "includes/conexion.php";

    $sql = "SELECT h.id_usuario, h.fecha_compra, h.cantidad, h.precio_unitario, p.nombre,
                   u.nombre AS cliente, u.correo
            FROM historial_compras h
            INNER JOIN productos p ON p.id_producto = h.id_producto
            INNER JOIN usuarios u ON u.id_usuario = h.id_usuario
            ORDER BY h.fecha_compra DESC, h.id_usuario, h.id_compra;";
    $resultado = mysqli_query($con, $sql);

    $compras = array();
    $piezas = 0;
    $vendido = 0;

    while ($row = mysqli_fetch_array($resultado)) {
        $clave = $row['id_usuario'] . " " . $row['fecha_compra'];
        if (!isset($compras[$clave])) {
            $compras[$clave] = array("fecha" => $row['fecha_compra'], "cliente" => $row['cliente'], "correo" => $row['correo'], "renglones" => array(), "total" => 0);
        }
        $compras[$clave]['renglones'][] = $row;
        $compras[$clave]['total'] += $row['precio_unitario'] * $row['cantidad'];
        $piezas += $row['cantidad'];
        $vendido += $row['precio_unitario'] * $row['cantidad'];
    }

    mysqli_close($con);

    $titulo = "Historial de compras";
    $pagina = "admin";
    include "includes/header.php";
?>

    <main class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <p class="etiqueta mb-1">Panel de administrador</p>
                <h1 class="mb-0">Historial de compras</h1>
            </div>
            <a class="btn btn-outline-carbon" href="admin.php">Volver al inventario</a>
        </div>

        <div class="row row-cols-1 row-cols-sm-3 g-3 mb-4">
            <div class="col">
                <div class="tarjeta p-3 h-100">
                    <p class="producto-fabricante mb-1">Compras</p>
                    <p class="detalle-precio mb-0"><?php echo count($compras); ?></p>
                </div>
            </div>
            <div class="col">
                <div class="tarjeta p-3 h-100">
                    <p class="producto-fabricante mb-1">Piezas vendidas</p>
                    <p class="detalle-precio mb-0"><?php echo number_format($piezas); ?></p>
                </div>
            </div>
            <div class="col">
                <div class="tarjeta p-3 h-100">
                    <p class="producto-fabricante mb-1">Total vendido</p>
                    <p class="detalle-precio mb-0">$<?php echo number_format($vendido, 2); ?></p>
                </div>
            </div>
        </div>

        <?php if (count($compras) == 0) { ?>
            <div class="tarjeta p-4">
                <p class="mb-0">Todavía no hay compras registradas.</p>
            </div>
        <?php } else { ?>
            <?php foreach ($compras as $compra) { ?>
                <div class="tarjeta p-3 mb-3">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                        <div>
                            <h2 class="h5 mb-0"><?php echo htmlspecialchars($compra['cliente']); ?></h2>
                            <p class="mb-0 text-break"><?php echo htmlspecialchars($compra['correo']); ?></p>
                        </div>
                        <p class="producto-fabricante mb-0"><?php echo date("d/m/Y H:i", strtotime($compra['fecha'])); ?></p>
                    </div>

                    <?php include "includes/tabla_compra.php"; ?>
                </div>
            <?php } ?>
        <?php } ?>
    </main>

<?php include "includes/footer.php"; ?>
