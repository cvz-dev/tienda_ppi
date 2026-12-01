                        <div class="table-responsive">
                            <table class="table table-sm align-middle detalle-compra mb-0">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th class="text-end">Cantidad</th>
                                        <th class="text-end d-none d-sm-table-cell">Precio</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($compra['renglones'] as $renglon) { ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($renglon['nombre']); ?></td>
                                            <td class="text-end"><?php echo $renglon['cantidad']; ?></td>
                                            <td class="text-end text-nowrap d-none d-sm-table-cell">$<?php echo number_format($renglon['precio_unitario'], 2); ?></td>
                                            <td class="text-end text-nowrap">$<?php echo number_format($renglon['precio_unitario'] * $renglon['cantidad'], 2); ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <p class="detalle-precio text-end mt-3 mb-0">Total: $<?php echo number_format($compra['total'], 2); ?> MXN</p>
