$(document).ready(function(){
    listar();
    
    // Inicializar modales (si usas Bootstrap 5)
    // var modalAgregar = new bootstrap.Modal(document.getElementById('modal'));
    // var modalEditar = new bootstrap.Modal(document.getElementById('modalEditar'));
});

// -------------------------------------------------------------------------------------------------
// Listar usuarios
//--------------------------------------------------------------------------------------------------
function listar(){
    $.ajax({
        url: 'app/controllers/usuariosController.php',
        type: 'POST',
        data: {action: 'listar'},
        dataType: 'json',
    })
    .done(function(data) {
        console.log(data);
        
        if (data.success) {
            let html = '';
            
            if (data.data && data.data.length > 0) {
                $.each(data.data, function(index, val) {
                    // Determinar el texto del estatus
                    let estatusText = val.estatus == 1 ? 'Activo' : 'Inactivo';
                    let estatusClass = val.estatus == 1 ? 'success' : 'danger';
                    
                    html += `
                        <tr>
                            <td>${val.id}</td>
                            <td>${val.nombre || ''} ${val.apellido || ''}</td>
                            <td>${estatusText}</td>
                            <td>${val.ID_rol || 3}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn bg-deep-orange btn-circle waves-effect waves-circle waves-float boton-update" data-id="${val.id}">
                                        <i class="material-icons">mode_edit</i>
                                    </button>
                                    <button type="button" class="btn bg-red btn-circle waves-effect waves-circle waves-float boton-borrar" data-id="${val.id}">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            } else {
                html = '<tr><td colspan="5" class="text-center">No hay usuarios registrados</td></tr>';
            }
            
            $('table tbody').html(html);
        } else {
            console.error(data);
            alert(data.msj || 'Error al listar usuarios');
        }
    })
    .fail(function(jqXHR, textStatus, errorThrown) {
        console.error('Error en la petición:', textStatus, errorThrown);
        alert('Error de conexión al servidor');
    });
}

// -------------------------------------------------------------------------------------------------
// Crear usuario
//--------------------------------------------------------------------------------------------------
$('#guardar').click(function() {
    crear();
});

function crear() {
    var nombre = $('#nombre').val();
    var apellido = $('#apellido').val();
    
    if (!nombre || !apellido) {
        alert('Por favor complete todos los campos');
        return;
    }
    
    $.ajax({
        url: 'app/controllers/usuariosController.php',
        type: 'POST',
        dataType: 'json',
        data: {
            action: 'crear',
            nombre: nombre,
            apellido: apellido
        },
    })
    .done(function(data) {
        if (data.success) {
            listar();
            $('#cerrar').click();
            
            // Limpiar formulario
            $('#cedula').val("");
            $('#nombre').val("");
            $('#apellido').val("");
            
            alert('Usuario registrado con éxito');
        } else {
            alert(data.msj || 'Error al guardar');
        }
    })
    .fail(function() {
        alert('Error de conexión al servidor');
    });
}

// -------------------------------------------------------------------------------------------------
// Consultar y editar usuario
//--------------------------------------------------------------------------------------------------
$("body").on("click", "button.boton-update", function(){
    var id = $(this).data("id");
    
    $.ajax({
        url: 'app/controllers/usuariosController.php',
        type: 'POST',
        dataType: 'json',
        data: {
            action: 'consultar',
            id: id
        },
    })
    .done(function(data) {
        if (data.success && data.data) {
            $('#idUsuario').val(data.data.id);
            $('#nombreEditar').val(data.data.nombre || '');
            $('#passwordEditar').val('');
            $('select#estatus option[value="'+ data.data.estatus +'"]').prop("selected", true);
            
            // Abrir modal de edición
            $('#abrirModalEditar').click();
            // Si usas Bootstrap 5, usa: var modal = new bootstrap.Modal(document.getElementById('modalEditar')); modal.show();
        } else {
            alert(data.msj || 'Error al consultar usuario');
        }
    })
    .fail(function() {
        alert('Error de conexión al servidor');
    });
});

$('#editar').click(function() {
    editar();
});

function editar() {
    var id = $('#idUsuario').val();
    var nombre = $('#nombreEditar').val();
    var apellido = $('#apellidoEditar').val();
    var password = $('#passwordEditar').val();
    var estatus = $('#estatus').val();
    
    if (!nombre || !apellido) {
        alert('Nombre y apellido son requeridos');
        return;
    }
    
    var data = {
        action: 'editar',
        id: id,
        nombre: nombre,
        apellido: apellido,
        estatus: estatus
    };
    
    // Solo incluir password si se ingresó una nueva
    if (password && password.trim() !== '') {
        data.password = password;
    }
    
    $.ajax({
        url: 'app/controllers/usuariosController.php',
        type: 'POST',
        dataType: 'json',
        data: data,
    })
    .done(function(data) {
        if (data.success) {
            listar();
            $('#cerrarEditar').click();
            alert('Usuario actualizado con éxito');
        } else {
            alert(data.msj || 'Error al actualizar');
        }
    })
    .fail(function() {
        alert('Error de conexión al servidor');
    });
}

// -------------------------------------------------------------------------------------------------
// Eliminar usuario
//--------------------------------------------------------------------------------------------------
$("body").on("click", "button.boton-borrar", function(){
    var id = $(this).data("id");
    
    if (confirm("¿Estás seguro de eliminar este usuario?")) {
        eliminar(id);
    }
});

function eliminar(id) {
    $.ajax({
        url: 'app/controllers/usuariosController.php',
        type: 'POST',
        dataType: 'json',
        data: {
            action: 'eliminar',
            id: id
        },
    })
    .done(function(data) {
        if (data.success) {
            listar();
            alert('Usuario eliminado');
        } else {
            alert(data.msj || 'Error al eliminar');
        }
    })
    .fail(function() {
        alert('Error de conexión al servidor');
    });
}