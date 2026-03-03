<div class="modal fade" id="modalMedida" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header headerRegister">
                <h4 class="modal-title" id="titleModal">Nueva Medida</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="formMedida" name="formMedida">
                <input type="hidden" id="id_medida" name="id_medida" value="">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Unidad de Medida <b class="text-danger">(*)</b></label>
                        <input type="text" name="txtMedida" id="txtMedida" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Abreviatura/Sigla <b class="text-danger">(*)</b></label>
                        <input type="text" name="txtAbreviatura" id="txtAbreviatura" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Codigo de Medida SIN <b class="text-danger">(*)</b></label>
                        <input type="number" name="txtCodigo" id="txtCodigo" class="form-control" required>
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