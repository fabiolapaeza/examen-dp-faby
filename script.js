let table = document.getElementById('table-1').getElementsByTagName('tbody')[0];

let data = [];
let gender = [];
let producto = {};
let form = document.querySelectorAll('.needs-validation')[0];
(function () {
    'use strict'
    clearForm();
    $('#table-button').hide();

    // Guarda en una variable el registro seleccionado y llena los datos en el formulario
    $(document).on('click','#table-1 > tbody > tr', function() {
        const id = $(this).find("td:nth-child(1)").text();
        producto = data.find(d => d.id_producto === id)
        for (const key in producto) {
            if (Object.hasOwnProperty.call(producto, key)) {
                const element = producto[key];
                $(`#${key}`).val(element);
            }
        }
        $('#alert-warning').hide();
    });
         
})()
   




/**
 * Método que recibe y muestra la información
 */
function displayData() {
    $.ajax({
        type: "GET",
        url: '/examen-dp-faby/controllers/ProductoController.php',
    }).done((html) => {
        // let rows = JSON.parse(html);
        console.log(html)
        generateRows(html);
    }).fail(() => {
        console.error(error);
        $('#alert-error').show();
    });
}

/**
 * Método que guarda un registro
 */
 function addData() {
    if (!form.checkValidity()) {
        form.classList.add('was-validated')
        return;        
    }
    let arr = $('#form').serializeArray();
    const datos = arr.map(data => data.value);
    $.ajax({
        type: "POST",
        url: '/ejerciciopb/api/addData.php',
        dataType: "json",
        data: {
            'data': JSON.stringify(datos)
        }
    }).done((html) => {
        displayData();
        clearForm();
    }).fail(() => {
        console.error(error);
        $('#alert-error').show();
    });
}

/**
 * Método que modifica un registro
 */
 function updateData() {
    let arr = $('#form').serializeArray();
    const datos = arr.map(data => data.value);
    datos.push(producto.id_producto);
    if (!producto.id_producto) {
        $('#alert-warning').show();
        return;
    }
    $.ajax({
        type: "POST",
        url: '/ejerciciopb/api/updateData.php',
        dataType: "json",
        data: {
            'data': JSON.stringify(datos)
        }
    }).done((html) => {
        displayData();
        clearForm();
    }).fail(() => {
        console.error(error);
        $('#alert-error').show();
    });
}

/**
 * Método que elimina un registro
 */
 function deleteData() {
    $.ajax({
        type: "GET",
        url: '/ejerciciopb/api/deleteData.php',
        dataType: "json",
        data: {
            'id_producto': producto.id_producto
        }
    }).done((html) => {
        displayData();
        clearForm();
        $('#modal').modal('hide');
    }).fail(() => {
        console.error(error);
        $('#alert-error').show();
    });
}

// Metodo que genera las filas de la tabla
function generateRows(datos) {
    table.innerHTML = '';
    data = datos;
    datos.forEach(element => {
        table.insertRow().innerHTML = `
            <td class="text-capitalize id">${element.Id}</td>
            <td class="text-capitalize">${element.Nombre}</td>
            <td class="text-capitalize">${element.Descripcion}</td>
            <td class="text-capitalize">${element.Stock}</td>
            <td class="text-capitalize">$ ${element.Precio}</td>
        `;
    });
}

// Limpia el formulario
function clearForm() {
    $('#alert-warning').hide();
    $('#alert-error').hide();
    producto = {
        name: '',
        descripcion: '',
        stock: '',
        precio: ''
    }
    for (const key in producto) {
        if (Object.hasOwnProperty.call(producto, key)) {
            const element = producto[key];
            $(`#${key}`).val(element);
        }
    }
    form.classList.remove('was-validated');
}

// Metodo que verifica si esta seleccionado un registro
function canDelete() {
    if (!producto.id_producto) {
        $('#alert-warning').show();
        return;
    }
    $('#modal').modal('show');
}

function getExcel() {
    const page = 'api/getExcel.php';
    $.ajax({
        url: page,
        type: 'POST',
        data: {
            export: true
        }
    }).done(() => {
        window.location = page;
    }).fail((error) => {
        console.error(error);
        $('#alert-error').show();
    });
}