<?php
    $total_carrito = 0;

    if (isset($_SESSION['id_usuario'])) {
        include "includes/conexion.php";

        $stmt_carrito = mysqli_prepare($con, "SELECT COALESCE(SUM(cantidad), 0) AS total FROM carrito WHERE id_usuario = ?;");
        mysqli_stmt_bind_param($stmt_carrito, "i", $_SESSION['id_usuario']);
        mysqli_stmt_execute($stmt_carrito);
        $total_carrito = mysqli_fetch_array(mysqli_stmt_get_result($stmt_carrito))['total'];
        mysqli_stmt_close($stmt_carrito);
        mysqli_close($con);
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rebuild - <?php echo htmlspecialchars($titulo); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link href="css/styles.css?v=<?php echo filemtime("css/styles.css"); ?>" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-rebuild">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?php include "includes/logo.php"; ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link <?php if ($pagina == "inicio") echo "active"; ?>" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link <?php if ($pagina == "catalogo") echo "active"; ?>" href="catalogo.php">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link <?php if ($pagina == "contacto") echo "active"; ?>" href="contacto.php">Contacto</a></li>
                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == "admin") { ?>
                        <li class="nav-item"><a class="nav-link <?php if ($pagina == "admin") echo "active"; ?>" href="admin.php">Administrador</a></li>
                    <?php } ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link icono-cuenta <?php if ($pagina == "carrito") echo "active"; ?>" href="carrito.php" title="Carrito" aria-label="Carrito, <?php echo $total_carrito; ?> productos">
                            <span class="position-relative d-flex">
                                <svg width="22" height="22" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                                    <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .49.598l-1 5a.5.5 0 0 1-.465.401l-9.397.472L4.415 11H13a.5.5 0 0 1 0 1H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l.84 4.479 9.144-.459L13.89 4zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                                </svg>
                                <?php if ($total_carrito > 0) { ?>
                                    <span class="badge rounded-pill contador-carrito position-absolute top-0 start-100 translate-middle"><?php echo $total_carrito; ?></span>
                                <?php } ?>
                            </span>
                            <span class="d-lg-none ms-3">Carrito</span>
                        </a>
                    </li>
                    <?php if (isset($_SESSION['id_usuario'])) { ?>
                        <li class="nav-item">
                            <a class="nav-link icono-cuenta <?php if ($pagina == "cuenta") echo "active"; ?>" href="cuenta.php" title="Mi cuenta" aria-label="Mi cuenta">
                                <svg width="22" height="22" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                    <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                                </svg>
                                <span class="d-lg-none ms-2">Mi cuenta</span>
                            </a>
                        </li>
                    <?php } else { ?>
                        <li class="nav-item"><a class="nav-link <?php if ($pagina == "login") echo "active"; ?>" href="login.php">Iniciar sesión</a></li>
                        <li class="nav-item"><a class="nav-link <?php if ($pagina == "registro") echo "active"; ?>" href="registro.php">Crear cuenta</a></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>
