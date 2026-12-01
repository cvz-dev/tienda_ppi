<?php
    include "includes/sesion.php";

    include "includes/solo_admin.php";
    include "includes/fotos.php";
    include "includes/conexion.php";

    $id = (int) ($_GET['id'] ?? 0);
    $errores = array();

    $stmt = mysqli_prepare($con, "SELECT nombre, descripcion, foto, precio, cantidad_almacen, fabricante, origen FROM productos WHERE id_producto = ?;");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $producto = mysqli_fetch_array($resultado);
    mysqli_stmt_close($stmt);

    if (!$producto) {
        mysqli_close($con);
        header("Location: admin.php");
        exit;
    }

    $nombre = $producto['nombre'];
    $descripcion = $producto['descripcion'];
    $precio = $producto['precio'];
    $cantidad_almacen = $producto['cantidad_almacen'];
    $fabricante = $producto['fabricante'];
    $origen = $producto['origen'];
    $foto = $producto['foto'];

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        include "includes/validar_producto.php";

        $hay_foto_nueva = isset($_FILES['foto']) && $_FILES['foto']['error'] != UPLOAD_ERR_NO_FILE;

        if (count($errores) == 0 && $hay_foto_nueva) {
            $foto = subir_foto($_FILES['foto'], $errores);
        }

        if (count($errores) == 0) {
            try {
                $stmt = mysqli_prepare($con, "UPDATE productos SET nombre = ?, descripcion = ?, foto = ?, precio = ?, cantidad_almacen = ?, fabricante = ?, origen = ? WHERE id_producto = ?;");
                mysqli_stmt_bind_param($stmt, "ssssissi", $nombre, $descripcion, $foto, $precio, $cantidad_almacen, $fabricante, $origen, $id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                mysqli_close($con);

                // La foto anterior ya no se usa
                if ($hay_foto_nueva) {
                    borrar_foto($producto['foto']);
                }

                header("Location: admin.php?guardado=1");
                exit;
            } catch (mysqli_sql_exception $e) {
                if ($hay_foto_nueva) {
                    borrar_foto($foto);
                }
                $errores[] = "No se pudieron guardar los cambios. Intenta de nuevo.";
            }
        }
    }

    mysqli_close($con);

    $accion = "editar_producto.php?id=" . $id;
    $boton = "Guardar cambios";
    $foto_actual = $producto['foto'];

    $titulo = "Editar producto";
    $pagina = "admin";
    include "includes/header.php";
?>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <p class="etiqueta mb-1">Panel de administrador</p>
                <h1 class="mb-4">Editar producto</h1>

                <?php include "includes/formulario_producto.php"; ?>
            </div>
        </div>
    </main>

<?php include "includes/footer.php"; ?>
