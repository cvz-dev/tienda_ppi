<?php
    $duracion = 60 * 60 * 24 * 30;

    ini_set("session.gc_maxlifetime", $duracion);
    session_set_cookie_params(array(
        "lifetime" => $duracion,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ));

    session_start();
?>
