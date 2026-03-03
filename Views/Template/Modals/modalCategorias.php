<div class="modal fade" id="modalCategoria" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header headerRegister">
                <h4 class="modal-title" id="titleModal">Nueva Categoría</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="formCategoria" name="formCategoria">
                <input type="hidden" id="id_categoria" name="id_categoria" value="">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nombre Categoría <b class="text-danger">(*)</b></label>
                        <input type="text" name="txtNombre" id="txtNombre" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Código Actividad/Producto (Impuestos) <b class="text-danger">(*)</b></label>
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