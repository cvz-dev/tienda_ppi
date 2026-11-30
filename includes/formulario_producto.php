                <?php if (count($errores) > 0) { ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php
                                foreach ($errores as $error) {
                                    echo "<li>" . $error . "</li>";
                                }
                            ?>
                        </ul>
                    </div>
                <?php } ?>

                <!-- enctype es necesario para enviar el archivo de la foto -->
                <form class="tarjeta p-4" action="<?php echo $accion; ?>" method="post" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="nombre">Nombre</label>
                            <input class="form-control" type="text" id="nombre" name="nombre" maxlength="150" value="<?php echo htmlspecialchars($nombre); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="descripcion">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="4" maxlength="2000" required><?php echo htmlspecialchars($descripcion); ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="precio">Precio (MXN)</label>
                            <input class="form-control" type="number" id="precio" name="precio" min="0.01" max="99999999.99" step="0.01" value="<?php echo htmlspecialchars($precio); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="cantidad_almacen">Cantidad en almacén</label>
                            <input class="form-control" type="number" id="cantidad_almacen" name="cantidad_almacen" min="0" max="999999" step="1" value="<?php echo htmlspecialchars($cantidad_almacen); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fabricante">Fabricante</label>
                            <input class="form-control" type="text" id="fabricante" name="fabricante" maxlength="100" value="<?php echo htmlspecialchars($fabricante); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="origen">Origen</label>
                            <input class="form-control" type="text" id="origen" name="origen" maxlength="100" value="<?php echo htmlspecialchars($origen); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="foto">Foto</label>
                            <?php if ($foto_actual != "") { ?>
                                <img src="<?php echo htmlspecialchars($foto_actual); ?>" class="formulario-foto tarjeta d-block mb-2" alt="Foto actual del producto">
                            <?php } ?>
                            <!-- Al editar la foto es opcional: si no se elige otra, se conserva la actual -->
                            <input class="form-control" type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" <?php if ($foto_actual == "") echo "required"; ?>>
                            <div class="form-text">
                                JPG, PNG o WebP de hasta 2 MB. Se ve mejor en proporción 4:3.
                                <?php if ($foto_actual != "") echo "Déjala vacía para conservar la actual."; ?>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button class="btn btn-musgo btn-lg" type="submit"><?php echo $boton; ?></button>
                        <a class="btn btn-outline-carbon btn-lg" href="admin.php">Cancelar</a>
                    </div>
                </form>

                <script>
                    const campoFoto = document.getElementById("foto");

                    campoFoto.addEventListener("change", function () {
                        const archivo = campoFoto.files[0];
                        let mensaje = "";

                        if (archivo && archivo.size > 2 * 1024 * 1024) {
                            mensaje = "La foto pesa demasiado. El máximo son 2 MB.";
                        }

                        campoFoto.setCustomValidity(mensaje);
                        campoFoto.reportValidity();
                    });
                </script>
