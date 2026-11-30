<?php
    $carpeta_fotos = "img/productos/subidas/";

    function subir_foto($archivo, &$errores) {
        global $carpeta_fotos;

        if ($archivo['error'] == UPLOAD_ERR_INI_SIZE || $archivo['error'] == UPLOAD_ERR_FORM_SIZE) {
            $errores[] = "La foto pesa demasiado. El máximo son 2 MB.";
            return "";
        }
        if ($archivo['error'] != UPLOAD_ERR_OK) {
            $errores[] = "No se pudo recibir la foto. Intenta de nuevo.";
            return "";
        }

        $tipos = array("image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp");
        $tipo = mime_content_type($archivo['tmp_name']);
        if (!isset($tipos[$tipo])) {
            $errores[] = "La foto debe ser una imagen JPG, PNG o WebP.";
            return "";
        }

        $ruta = $carpeta_fotos . uniqid("producto_") . "." . $tipos[$tipo];
        if (!is_writable($carpeta_fotos) || !move_uploaded_file($archivo['tmp_name'], $ruta)) {
            $errores[] = "No se pudo guardar la foto en el servidor.";
            return "";
        }

        return $ruta;
    }

    function borrar_foto($ruta) {
        global $carpeta_fotos;

        if (str_starts_with($ruta, $carpeta_fotos) && is_file($ruta)) {
            unlink($ruta);
        }
    }
?>
