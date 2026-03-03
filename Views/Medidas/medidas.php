<?php 
    headerAdmin($data); 
    getModal("modalMedidas", $data);
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row m-2">
                <div class="col-sm-6">
                    <h1><?= $data['page_title'];?></h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content px-4">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <button type="button" class="btn btn-primary" onclick="openModal();"><i class="fa fa-plus"></i> Nueva Medida</button>
            </div>
            <div class="card-body">
                <table id="tableMedidas" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Unidad de Medida</th>
                            <th>Abreviatura/Sigla</th>
                            <th>Código medida SIN</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </section>
</div>
<?php footerAdmin($data); ?>