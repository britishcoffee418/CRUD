$(document).ready(function(){
    listarProductos();
    
    // Abrir modal de agregar
    $('#abrirModalProducto').click(function() {
        $('#modalProducto').modal('show');
    });
});

// -------------------------------------------------------------------------------------------------
// Listar productos
//--------------------------------------------------------------------------------------------------
function listarProductos() {
    $.ajax({
        url: 'app/controllers/productosController.php',
        type: 'POST',
        data: {action: 'listar'},
        dataType: 'json',
    })
    .done(function(data) {
        console.log('Productos:', data);
        
        if (data.success) {
            let html = '';
            
            if (data.data && data.data.length > 0) {
                $.each(data.data, function(index, producto) {
                    let precioFormateado = parseFloat(producto.precio).toFixed(2);
                    let stockClass = producto.stock <= 5 ? 'label-danger' : 'label-success';
                    
                    html += `
                        <tr id="producto-${producto.ID}">
                            <td>${producto.ID}</td>
                            <td><strong>${escapeHtml(producto.Nombre)}</strong></td>
                            <td>${escapeHtml(producto.Marca) || '-'}</td>
                            <td class="text-right">Bs ${precioFormateado}</td>
                            <td class="text-center">
                                <span class="label ${stockClass}">${producto.stock}</span>
                            </td>
                            <td class="text-center">${producto.Codigo_barras || '-'}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-warning btn-circle waves-effect waves-circle waves-float btn-editar" data-id="${producto.ID}" title="Editar">
                                    <i class="material-icons">mode_edit</i>
                                </button>
                                <button type="button" class="btn btn-danger btn-circle waves-effect waves-circle waves-float btn-eliminar" data-id="${producto.ID}" title="Eliminar">
                                    <i class="material-icons">delete</i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
            } else {
                html = '<tr><td colspan="7" class="text-center">No hay productos registrados</td></tr>';
            }
            
            $('#tablaProductos tbody').html(html);
        } else {
            console.error(data);
            alert(data.msj || 'Error al listar productos');
            $('#tablaProductos tbody').html('<tr><td colspan="7" class="text-center">Error al cargar productos</td></tr>');
        }
    })
    .fail(function(jqXHR, textStatus, errorThrown) {
        console.error('Error en la petición:', textStatus, errorThrown);
        alert('Error de conexión al servidor');
        $('#tablaProductos tbody').html('<tr><td colspan="7" class="text-center">Error de conexión</td></tr>');
    });
}

// Función para escapar caracteres HTML
function escapeHtml(str) {
    if (!str) return '';
    return str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// -------------------------------------------------------------------------------------------------
// Crear producto
//--------------------------------------------------------------------------------------------------
$('#guardarProducto').click(function() {
    crearProducto();
});

function crearProducto() {
    var nombre = $('#nombreProducto').val().trim();
    var precio = $('#precioProducto').val();
    var stock = $('#stockProducto').val();
    
    if (!nombre) {
        alert('El nombre del producto es requerido');
        $('#nombreProducto').focus();
        return false;
    }
    
    if (!precio || parseFloat(precio) <= 0) {
        alert('El precio debe ser mayor a 0');
        $('#precioProducto').focus();
        return false;
    }
    
    if (stock === '' || parseInt(stock) < 0) {
        alert('El stock no puede ser negativo');
        $('#stockProducto').focus();
        return false;
    }
    
    var data = {
        action: 'crear',
        nombre: nombre,
        precio: parseFloat(precio),
        stock: parseInt(stock),
        marca: $('#marcaProducto').val().trim() || '',
        codigo_barras: $('#codigoBarrasProducto').val().trim() || 0
    };
    
    console.log('Enviando datos:', data);
    
    $.ajax({
        url: 'app/controllers/productosController.php',
        type: 'POST',
        dataType: 'json',
        data: data,
    })
    .done(function(response) {
        console.log('Respuesta:', response);
        if (response.success) {
            $('#modalProducto').modal('hide');
            listarProductos();
            
            // Limpiar formulario
            $('#nombreProducto').val('');
            $('#precioProducto').val('');
            $('#stockProducto').val('');
            $('#marcaProducto').val('');
            $('#codigoBarrasProducto').val('');
            
            alert('Producto registrado con éxito');
        } else {
            alert(response.msj || 'Error al guardar el producto');
        }
    })
    .fail(function(jqXHR, textStatus, errorThrown) {
        console.error('Error AJAX:', textStatus, errorThrown);
        alert('Error de conexión al servidor: ' + textStatus);
    });
}

// -------------------------------------------------------------------------------------------------
// Editar producto
//--------------------------------------------------------------------------------------------------
$("body").on("click", ".btn-editar", function(){
    var id = $(this).data("id");
    
    $.ajax({
        url: 'app/controllers/productosController.php',
        type: 'POST',
        dataType: 'json',
        data: {
            action: 'consultar',
            id: id
        },
    })
    .done(function(data) {
        if (data.success && data.data) {
            var producto = data.data;
            $('#idProducto').val(producto.ID);
            $('#nombreProductoEditar').val(producto.Nombre);
            $('#precioProductoEditar').val(producto.precio);
            $('#stockProductoEditar').val(producto.stock);
            $('#marcaProductoEditar').val(producto.Marca || '');
            $('#codigoBarrasProductoEditar').val(producto.Codigo_barras || '');
            
            $('#modalEditarProducto').modal('show');
        } else {
            alert(data.msj || 'Error al consultar el producto');
        }
    })
    .fail(function() {
        alert('Error de conexión al servidor');
    });
});

$('#editarProducto').click(function() {
    editarProducto();
});

function editarProducto() {
    var id = $('#idProducto').val();
    var nombre = $('#nombreProductoEditar').val().trim();
    var precio = $('#precioProductoEditar').val();
    var stock = $('#stockProductoEditar').val();
    
    if (!nombre) {
        alert('El nombre del producto es requerido');
        $('#nombreProductoEditar').focus();
        return false;
    }
    
    if (!precio || parseFloat(precio) <= 0) {
        alert('El precio debe ser mayor a 0');
        $('#precioProductoEditar').focus();
        return false;
    }
    
    if (stock === '' || parseInt(stock) < 0) {
        alert('El stock no puede ser negativo');
        $('#stockProductoEditar').focus();
        return false;
    }
    
    var data = {
        action: 'editar',
        id: id,
        nombre: nombre,
        precio: parseFloat(precio),
        stock: parseInt(stock),
        marca: $('#marcaProductoEditar').val().trim() || '',
        codigo_barras: $('#codigoBarrasProductoEditar').val().trim() || 0
    };
    
    console.log('Enviando edición:', data);
    
    $.ajax({
        url: 'app/controllers/productosController.php',
        type: 'POST',
        dataType: 'json',
        data: data,
    })
    .done(function(response) {
        console.log('Respuesta edición:', response);
        if (response.success) {
            $('#modalEditarProducto').modal('hide');
            listarProductos();
            alert('Producto actualizado con éxito');
        } else {
            alert(response.msj || 'Error al actualizar el producto');
        }
    })
    .fail(function(jqXHR, textStatus, errorThrown) {
        console.error('Error AJAX:', textStatus, errorThrown);
        alert('Error de conexión al servidor: ' + textStatus);
    });
}

// -------------------------------------------------------------------------------------------------
// Eliminar producto
//--------------------------------------------------------------------------------------------------
$("body").on("click", ".btn-eliminar", function(){
    var id = $(this).data("id");
    
    if (confirm("¿Estás seguro de eliminar este producto?")) {
        eliminarProducto(id);
    }
});

function eliminarProducto(id) {
    $.ajax({
        url: 'app/controllers/productosController.php',
        type: 'POST',
        dataType: 'json',
        data: {
            action: 'eliminar',
            id: id
        },
    })
    .done(function(data) {
        if (data.success) {
            listarProductos();
            alert('Producto eliminado');
        } else {
            alert(data.msj || 'Error al eliminar el producto');
        }
    })
    .fail(function() {
        alert('Error de conexión al servidor');
    });
}

// Permitir enviar formulario con Enter
$(document).on('keypress', '#formularioProducto input', function(e) {
    if (e.which == 13) {
        e.preventDefault();
        $('#guardarProducto').click();
    }
});

$(document).on('keypress', '#formularioEditarProducto input', function(e) {
    if (e.which == 13) {
        e.preventDefault();
        $('#editarProducto').click();
    }
});