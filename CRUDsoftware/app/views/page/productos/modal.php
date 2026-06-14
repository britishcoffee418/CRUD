<!-- Modal para Agregar Producto -->
<div class="modal fade" id="modalProducto" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header modal-col-grey">
                <h4 class="modal-title"> Agregar Producto </h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <form id="formularioProducto">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">shopping_cart</i>
                                </span>
                                <div class="form-line">
                                    <input type="text" class="form-control" placeholder="Nombre del Producto" id="nombreProducto" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">branding_watermark</i>
                                </span>
                                <div class="form-line">
                                    <input type="text" class="form-control" placeholder="Marca" id="marcaProducto">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">attach_money</i>
                                </span>
                                <div class="form-line">
                                    <input type="number" step="0.01" class="form-control" placeholder="Precio" id="precioProducto" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">inventory</i>
                                </span>
                                <div class="form-line">
                                    <input type="number" class="form-control" placeholder="Stock" id="stockProducto" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">qr_code_scanner</i>
                                </span>
                                <div class="form-line">
                                    <input type="text" class="form-control" placeholder="Código de Barras" id="codigoBarrasProducto">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success waves-effect" id="guardarProducto"> Guardar </button>
                <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal" id="cerrarModalProducto"> Cerrar </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Editar Producto -->
<div class="modal fade" id="modalEditarProducto" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header modal-col-grey">
                <h4 class="modal-title"> Editar Producto </h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <form id="formularioEditarProducto">
                        <input type="hidden" id="idProducto">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">shopping_cart</i>
                                </span>
                                <div class="form-line">
                                    <input type="text" class="form-control" placeholder="Nombre del Producto" id="nombreProductoEditar" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">branding_watermark</i>
                                </span>
                                <div class="form-line">
                                    <input type="text" class="form-control" placeholder="Marca" id="marcaProductoEditar">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">attach_money</i>
                                </span>
                                <div class="form-line">
                                    <input type="number" step="0.01" class="form-control" placeholder="Precio" id="precioProductoEditar" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">inventory</i>
                                </span>
                                <div class="form-line">
                                    <input type="number" class="form-control" placeholder="Stock" id="stockProductoEditar" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">qr_code_scanner</i>
                                </span>
                                <div class="form-line">
                                    <input type="text" class="form-control" placeholder="Código de Barras" id="codigoBarrasProductoEditar">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success waves-effect" id="editarProducto"> Actualizar </button>
                <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal" id="cerrarModalEditarProducto"> Cerrar </button>
            </div>
        </div>
    </div>
</div>

<!-- Botones ocultos para abrir modales -->
<button type="button" style="display: none;" id="abrirModalEditarProductoBtn" data-toggle="modal" data-target="#modalEditarProducto"></button>