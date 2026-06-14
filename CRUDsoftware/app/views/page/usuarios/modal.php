<!-- Modal para Agregar Usuario -->
<div class="modal fade" id="modal" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header modal-col-grey">
                <h4 class="modal-title" id="defaultModalLabel"> Agregar Usuario </h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <form id="formulario">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">person</i>
                                </span>
                                <div class="form-line">
                                    <input type="text" class="form-control" placeholder="Nombre de Usuario" id="nombre" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">person</i>
                                </span>
                                <div class="form-line">
                                    <input type="text" class="form-control" placeholder="Apellido" id="apellido">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <small class="text-muted">La contraseña por defecto será: 123456</small>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success waves-effect" id="guardar"> Guardar </button>
                <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal" id="cerrar"> Cerrar </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Editar Usuario -->
<div class="modal fade" id="modalEditar" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header modal-col-grey">
                <h4 class="modal-title" id="defaultModalLabel"> Editar Usuario </h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <form id="formularioEditar">
                        <input type="hidden" id="idUsuario">
                        
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">person</i>
                                </span>
                                <div class="form-line">
                                    <input type="text" class="form-control" placeholder="Nombre de Usuario" id="nombreEditar" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">person</i>
                                </span>
                                <div class="form-line">
                                    <input type="text" class="form-control" placeholder="Apellido" id="apellidoEditar" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">vpn_key</i>
                                </span>
                                <div class="form-line">
                                    <input type="password" class="form-control" placeholder="Nueva Contraseña (opcional)" id="passwordEditar">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <p><b>Estatus</b></p>
                            <select class="form-control show-tick" id="estatus">
                                <option value="1"> Activo </option>
                                <option value="0"> Inactivo </option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <p><b>Rol</b></p>
                            <select class="form-control show-tick" id="rol" disabled>
                                <option value="3"> Usuario Normal </option>
                            </select>
                            <small class="text-muted">El rol se asigna desde el panel de administración</small>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success waves-effect" id="editar"> Actualizar </button>
                <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal" id="cerrarEditar"> Cerrar </button>
            </div>
        </div>
    </div>
</div>