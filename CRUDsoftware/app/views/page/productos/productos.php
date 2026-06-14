<section class="content">
    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <center style="color: white;"> Lista de Productos </center>
                        </h2>
                        <button type="button" class="btn btn-success btn-circle waves-effect waves-circle waves-float" id="abrirModalProducto">
                            <i class="material-icons">add</i>
                        </button>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-striped" id="tablaProductos">
                            <thead>
                                <tr>
                                    <th> ID </th>
                                    <th> Nombre </th>
                                    <th> Marca </th>
                                    <th> Precio </th>
                                    <th> Stock </th>
                                    <th> Código de Barras </th>
                                    <th> Opciones </th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Los datos se cargan dinámicamente con JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'app/views/page/productos/modal.php'; ?>
<script src="public/js/productos.js"></script>