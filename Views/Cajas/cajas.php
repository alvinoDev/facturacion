<?php 
    headerAdmin($data); 
    getModal("modalCajas", $data);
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
                <button type="button" class="btn btn-primary" onclick="openModal();"><i class="fa fa-plus"></i> Nueva Caja</button>
            </div>
            <div class="card-body">
                <table id="tableCajas" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre de la Caja</th>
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