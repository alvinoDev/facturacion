<div class="modal fade" id="modalCliente" role="dialog">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header headerRegister">
                <h4 class="modal-title" id="titleModal">Nuevo Cliente</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formCliente" name="formCliente">
                <input type="hidden" id="id_cliente" name="id_cliente" value="">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="txtRazonSocial">Razón Social / Nombre <b class="text-danger">(*)</b></label>
                                <input type="text" name="txtRazonSocial" id="txtRazonSocial" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="txtDocumento">Documento ID (NIT/CI) <b class="text-danger">(*)</b></label>
                                <input type="text" name="txtDocumento" id="txtDocumento" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="txtComplemento">Complemento</label>
                                <input type="text" name="txtComplemento" id="txtComplemento" class="form-control" placeholder="Ej: 1P">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="sltTipoDocumento">Tipo de Documento <b class="text-danger">(*)</b></label>
                                <select name="sltTipoDocumento" id="sltTipoDocumento" class="form-control" required></select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="txtEmail">Correo Electronico</label>
                                <input type="email" name="txtEmail" id="txtEmail" class="form-control">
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
    </div>
</div>