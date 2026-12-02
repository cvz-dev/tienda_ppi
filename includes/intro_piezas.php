<?php
    // Componentes que flotan alrededor del logo en la intro del inicio.
    // Las imágenes tienen fondo transparente y están en img/piezas/.
    //
    // Se acomodan en tres planos para dar profundidad, como una foto con desenfoque:
    //   cerca -> grandes, cortadas por la orilla, un poco borrosas y se mueven MÁS rápido que la página
    //   medio -> tamaño normal y nítidas
    //   lejos -> chicas, algo transparentes y se quedan atrás al hacer scroll
    // En data-parallax: negativo = se adelanta (cerca), positivo = se queda atrás (lejos).
    //
    // Cada pieza: imagen, plano, x, y, ancho, giro, parallax, retraso al flotar,
    // si solo se muestra en pantallas medianas o más grandes y, opcional, otra x para celular.
    // Las imágenes dejan margen alrededor de la pieza, por eso los anchos son más grandes
    // que lo que se ve.

    $piezas = array(
        // Cerca
        array("ventilador", "cerca", "-7%", "56%", "320px", "-8deg",  "-0.35", "-3s",   false),
        array("bateria",    "cerca", "76%", "70%", "400px", "-10deg", "-0.3",  "-2s",   false, "48%"),
        // Medio
        array("ram",        "medio", "6%",  "11%", "240px", "-8deg",  "0.1",   "0s",    false),
        array("cpu",        "medio", "76%", "9%",  "160px", "6deg",   "0.12",  "-1.5s", false, "66%"),
        array("camara",     "medio", "22%", "69%", "130px", "8deg",   "0.05",  "-1.1s", true),
        // Lejos
        array("tornillo",   "lejos", "31%", "13%", "60px",  "0deg",   "0.5",   "-0.8s", true),
        array("tornillo",   "lejos", "62%", "84%", "54px",  "40deg",  "0.55",  "-2.6s", true),
        array("ssd",        "lejos", "84%", "38%", "130px", "70deg",  "0.45",  "-3.4s", true)
    );
?>
<div class="intro-piezas" aria-hidden="true">
    <?php
        foreach ($piezas as $pieza) {
            $clase_capa = "pieza-capa capa-" . $pieza[1];
            if ($pieza[8]) {
                $clase_capa .= " d-none d-md-block";
            }

            // Posición: si la pieza trae una x para celular se agrega como --xm
            $posicion = "--x: " . $pieza[2] . "; --y: " . $pieza[3] . ";";
            $posicion .= " --dx: " . (50 - floatval($pieza[2])) . "vw; --dy: " . (50 - floatval($pieza[3])) . "vh;";
            if (isset($pieza[9])) {
                $posicion .= " --xm: " . $pieza[9] . "; --dxm: " . (50 - floatval($pieza[9])) . "vw;";
            }

            echo "<div class='" . $clase_capa . "' data-parallax='" . $pieza[6] . "' style='" . $posicion . "'>";
            echo "<div class='pieza-flotante " . $pieza[1] . "' style='--t: " . $pieza[4] . "; --r: " . $pieza[5] . "; --d: " . $pieza[7] . ";'>";
            echo "<img src='img/piezas/" . $pieza[0] . ".webp' alt=''>";
            echo "</div>";
            echo "</div>";
        }
    ?>
</div>
