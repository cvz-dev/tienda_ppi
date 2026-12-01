<?php
    include "includes/sesion.php";

    include "includes/solo_admin.php";
    include "includes/fotos.php";

    $nombre = "";
    $descripcion = "";
    $precio = "";
    $cantidad_almacen = "";
    $fabricante = "";
    $origen = "";

    $errores = array();

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        include "includes/validar_producto.php";

        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] == UPLOAD_ERR_NO_FILE) {
            $errores[] = "Selecciona una foto.";
        }

        // La foto se guarda solo cuando los demás datos están bien
        if (count($errores) == 0) {
            $foto = subir_foto($_FILES['foto'], $errores);
        }

        if (count($errores) == 0) {
            include "includes/conexion.php";

            try {
                $stmt = mysqli_prepare($con, "INSERT INTO productos (nombre, descripcion, foto, precio, cantidad_almacen, fabricante, origen) VALUES (?, ?, ?, ?, ?, ?, ?);");
                mysqli_stmt_bind_param($stmt, "ssssiss", $nombre, $descripcion, $foto, $precio, $cantidad_almacen, $fabricante, $origen);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                mysqli_close($con);

                header("Location: admin.php?agregado=1");
                exit;
            } catch (mysqli_sql_exception $e) {
                borrar_foto($foto);
                mysqli_close($con);
                $errores[] = "No se pudo agregar el producto. Intenta de nuevo.";
            }
        }
    }

    // Datos que usa el formulario
    $accion = "agregar_producto.php";
    $boton = "Agregar producto";
    $foto_actual = "";

    $titulo = "Agregar producto";
    $pagina = "admin";
    include "includes/header.php";
?>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <p class="etiqueta mb-1">Panel de administrador</p>
                <h1 class="mb-4">Agregar producto</h1>

                <?php include "includes/formulario_producto.php"; ?>
            </div>
        </div>
    </main>

<?php include "includes/footer.php"; ?>
