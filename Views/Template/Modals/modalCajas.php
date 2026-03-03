<div class="modal fade" id="modalCaja" role="dialog">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header headerRegister">
                <h4 class="modal-title" id="titleModal">Nueva Caja</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="formCaja" name="formCaja">
                <input type="hidden" id="id_caja" name="id_caja" value="">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nombre de Caja <b class="text-danger">(*)</b></label>
                        <input type="text" name="txtCaja" id="txtCaja" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="btnActionForm" class="btn btn-primary"><span id="btnText">Guardar</span></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>