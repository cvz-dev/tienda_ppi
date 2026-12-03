<?php
    include "includes/sesion.php";

    $titulo = "Inicio";
    $pagina = "inicio";
    include "includes/header.php";
?>

    <main>
        <!-- La animación de entrada solo corre en la primera visita o al recargar.
             Va antes de la intro para que se decida antes de dibujarla -->
        <script>
            const tipoCarga = performance.getEntriesByType("navigation")[0].type;
            if (sessionStorage.getItem("introVista") && tipoCarga !== "reload") {
                document.documentElement.classList.add("sin-intro");
            }
            sessionStorage.setItem("introVista", "si");
        </script>

        <!-- 1. Intro: logo, nombre y slogan a pantalla completa -->
        <section class="intro">
            <!-- Componentes y módulos que flotan alrededor del logo -->
            <?php include "includes/intro_piezas.php"; ?>

            <div class="intro-contenido text-center" data-parallax="0.35" data-desvanecer>
                <h1 class="intro-marca"><?php include "includes/logo.php"; ?></h1>
                <p class="intro-slogan">Ábrelo. Repáralo. Mejóralo.</p>
            </div>
            <a class="intro-bajar" href="#equipos" aria-label="Ver más">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </a>
        </section>

        <!-- 2. Imagen principal con parallax -->
        <section class="vitrina text-center" id="equipos">
            <div class="container">
                <div class="vitrina-imagen" data-parallax="-0.08">
                    <img src="img/hero.webp" alt="Laptop rebuild. junto a su interior abierto, sus módulos de puertos y un desarmador">
                </div>
                <div class="revelar">
                    <p class="etiqueta mb-1">Hardware modular</p>
                    <h2 class="vitrina-titulo">Si una pieza falla, cambias solo esa pieza.</h2>
                    <p class="lead vitrina-texto mx-auto mt-3">
                        Laptops, PCs y teléfonos hechos por módulos: batería, puertos, cámara y
                        componentes que tú mismo puedes reemplazar.
                    </p>
                    <a class="btn btn-musgo btn-lg mt-2" href="catalogo.php">Ver catálogo</a>
                    <?php if (!isset($_SESSION['id_usuario'])) { ?>
                        <a class="btn btn-outline-carbon btn-lg mt-2 ms-2" href="registro.php">Crear cuenta</a>
                    <?php } ?>
                </div>
            </div>
        </section>

        <!-- Teléfono y sus módulos -->
        <section class="vitrina text-center">
            <div class="container">
                <div class="vitrina-imagen" data-parallax="-0.08">
                    <img src="img/hero_telefono.webp" alt="Teléfono rebuild. de frente, por detrás y abierto, junto a sus módulos y su tapa">
                </div>
                <div class="revelar">
                    <p class="etiqueta mb-1">Teléfonos modulares</p>
                    <h2 class="vitrina-titulo">Tu teléfono, módulo por módulo.</h2>
                    <p class="lead vitrina-texto mx-auto mt-3">
                        Cámara, altavoz, puerto de carga y charola SIM salen por separado.
                        Cambias el que falla o el que quieres mejorar.
                    </p>
                    <a class="btn btn-musgo btn-lg mt-2" href="catalogo.php">Ver catálogo</a>
                </div>
            </div>
        </section>

        <!-- 3. Categorías con foto; aparecen al llegar a ellas -->
        <section class="container pb-5">
            <div class="row g-4">
                <div class="col-md-4 revelar">
                    <div class="tarjeta producto categoria h-100 position-relative">
                        <img src="img/categorias/laptops.webp" class="categoria-foto" alt="Laptop modular con su batería y un módulo de puertos separados">
                        <div class="p-4">
                            <h3><a class="stretched-link" href="catalogo.php">Laptops</a></h3>
                            <p class="mb-0">Pantalla, puertos, teclado y batería intercambiables.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 revelar retraso-1">
                    <div class="tarjeta producto categoria h-100 position-relative">
                        <img src="img/categorias/pcs.webp" class="categoria-foto" alt="PC modular abierta con la tarjeta de video y la memoria fuera de su lugar">
                        <div class="p-4">
                            <h3><a class="stretched-link" href="catalogo.php">PCs</a></h3>
                            <p class="mb-0">Gabinetes y componentes para armar desde cero.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 revelar retraso-2">
                    <div class="tarjeta producto categoria h-100 position-relative">
                        <img src="img/categorias/telefonos.webp" class="categoria-foto" alt="Teléfono modular visto por detrás con la cámara y la batería separadas">
                        <div class="p-4">
                            <h3><a class="stretched-link" href="catalogo.php">Teléfonos</a></h3>
                            <p class="mb-0">Pantalla, cámara y batería que puedes reemplazar.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="container pb-5 revelar">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <p class="etiqueta mb-1">Del catálogo</p>
                    <h2 class="mb-0">Destacados</h2>
                </div>
                <a class="enlace-simple" href="catalogo.php">Ver todo &rarr;</a>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <?php
                    include "includes/conexion.php";

                    // Cuatro productos con existencias, elegidos al azar en cada visita
                    $sql = "SELECT id_producto, nombre, foto, precio, cantidad_almacen, fabricante FROM productos WHERE cantidad_almacen > 0 ORDER BY RAND() LIMIT 4;";
                    $resultado = mysqli_query($con, $sql);

                    while ($row = mysqli_fetch_array($resultado)) {
                        echo "<div class='col'>";
                        echo "<div class='tarjeta producto h-100 position-relative'>";
                        echo "<img src='" . htmlspecialchars($row['foto']) . "' class='producto-foto' alt='" . htmlspecialchars($row['nombre']) . "'>";
                        echo "<div class='p-3'>";
                        echo "<p class='producto-fabricante mb-1'>" . htmlspecialchars($row['fabricante']) . "</p>";
                        echo "<h3 class='producto-nombre'><a class='stretched-link' href='producto.php?id=" . $row['id_producto'] . "'>" . htmlspecialchars($row['nombre']) . "</a></h3>";
                        echo "<p class='producto-precio mb-0'>$" . number_format($row['precio'], 2) . " MXN</p>";
                        echo "</div>";
                        echo "</div>";
                        echo "</div>";
                    }

                    mysqli_close($con);
                ?>
            </div>
        </section>
    </main>

    <!-- Animaciones del inicio: parallax y aparición al hacer scroll -->
    <script src="js/inicio.js"></script>

<?php include "includes/footer.php"; ?>
