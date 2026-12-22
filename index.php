<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
    <!-- CSS only -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-wEmeIV1mKuiNpC+IOBjI7aAzPcEZeedi5yW5f2yOq55WWLwNGmvvx4Um1vskeMj0" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-Piv4xVNRyMGpqkS2by6br4gNJ7DXjqk09RmUpJ8jgGtD7zP9yug3goQfGII0yAns" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <style>
        td.id, th.id {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <form class="row g-3 needs-validation border p-4 rounded" novalidate id="form">
            <div class="alert alert-warning" id="alert-warning">
                <strong>¡Advertencia!</strong> Debes seleccionar un registro de la tabla.
            </div>
            <div class="alert alert-danger" id="alert-error">
                <strong>¡Error!</strong> Ocurrió un error interno.
            </div>
            <div class="col-md-12">
                <h4>Formulario</h4>
            </div>
            <div class="col-md-3">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="name" value="" name="name" maxlength="100" required>
                <div class="invalid-feedback">
                    Campo requerido.
                </div>
            </div>
            <div class="col-md-4">
                <label for="address" class="form-label">Descripcion</label>
                <input type="text" class="form-control" id="address" value="" name="address" maxlength="255" required>
                <div class="invalid-feedback">
                    Campo requerido.
                </div>
            </div>
            <div class="col-md-3">
                <label for="age" class="form-label">Stock</label>
                <input type="text" class="form-control" id="age" value="" name="age" maxlength="3" required>
                <div class="invalid-feedback">
                    Campo requerido.
                </div>
            </div>

            <div class="col-md-2">
                <label for="precio" class="form-label">Precio</label>
                <input type="text" class="form-control" id="precio" name="precio" required>
                <div class="invalid-feedback">
                    Campo requerido.
                </div>
            </div>

            <div class="col-md-12 mt-5">
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-2">
                    <form method="post">
                        <button type="button" class="btn btn-outline-secondary" onclick="$('#table-button').show();displayData();">
                        <i class="bi-search"></i>
                            Buscar
                        </button>
                    </form>
                    <button class="btn btn-success" type="button" onclick="addData()">Guardar</button>
                    <button class="btn btn-primary" type="button" onclick="updateData()">Modificar</button>
                    <button class="btn btn-danger" type="button" onclick="canDelete()">Borrar</button>
                </div>
            </div>
        </form>
   
        <div id="table-button">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-2 mt-5">
                <button class="btn btn-success" type="button" onclick="getExcel()">Guardar Excel</button>
            </div>
            <table class="table table-bordered table-hover mt-5" id="table-1">
                <thead class="table-dark">
                    <tr>
                        <th scope="col" class="id">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Descripcion</th>
                        <th scope="col">Stock</th>
                        <th scope="col">Precio</th>
                    </tr>
                </thead>
                <tbody>
                
                </tbody>
            </table>
           
        </div>

    </div>

        
    <!-- Modal -->
    <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalLabel">Borrar elemento</h5>
            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            Los cambios no son reversibles ¿Está seguro de borrar el elemento?
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-danger" onclick="deleteData()">Borrar</button>
        </div>
        </div>
    </div>
    </div>
</body>
<script src="validations.js"></script>
<script src="script.js"></script>
</html>

