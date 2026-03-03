<div class="modal fade" id="modalUsuario" role="dialog">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header headerRegister">
                <h4 class="modal-title" id="titleModal">Registrar nueva informacion</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form role="formulario" id="formUsuario" name="formUsuario">
                <input type="hidden" id="id_usuario" name="id_usuario" value="">

                <div class="modal-body">
                    <p class="text-primary">Los campos con <b class="text-danger">(*)</b> son obligatorios.</p>
                    <div class="row">
                        <div class="col-sm-6">
                            <!-- text input -->
                            <div class="form-group">
                                <label for="txtNombre">Nombre <b class="text-danger">(*)</b> </label> 
                                <input type="text" name="txtNombre" id="txtNombre" class="form-control" maxlength="55" placeholder="Ingrese el nombre del usuario..." required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="listCaja">Caja Asignada <b class="text-danger">(*)</b></label>
                                <select class="form-control" id="listCaja" name="listCaja" required>
                                    </select>
                            </div>
                        </div>
                    </div>
                    <div class="row callout callout-info">
                        <div class="col-sm-12">
                            <div class="row pb-4">
                                <div class="col-sm-12 text-center">
                                    <h5 class="modal-title">Datos de Sesion</h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="txtNick">Usuario <b class="text-danger">(*)</b> </label> 
                                        <input type="text" class="form-control valUsuario" id="txtNick" name="txtNick" placeholder="Ingresa un Usuario..." required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label id="labelClave" for="txtClave">Contraseña</label>
                                        <input type="password" class="form-control" id="txtClave" name="txtClave" placeholder="Ingresa una contraseña...">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="submit" id="btnActionForm" class="btn btn-primary"><span id="btnText">Guardar</span></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
