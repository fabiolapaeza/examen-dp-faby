(function () {
    'use strict'

    // Validaciones
    $('#stock').on('input', function () { 
        this.value = this.value.replace(/[^0-9]/g,'');
        if (Number(this.value) === 0) {
            this.value = null;
        }
    });
    $('#nombre').bind('keypress', function (event) { 
        var regex = new RegExp("^[a-zA-Z ]+$");
        var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
        if (!regex.test(key)) {
          return false;
        }
    });
    $('#precio').bind('keypress', function (event) { 
        let charCode = !event.charCode ? event.which : event.charCode
        let ist = this.value.indexOf('.') != -1 ? this.value.split('.')[1].length : -1; // Verifica que solo sean 2 decimales
        if (
            (charCode != 46 || this.value.indexOf('.') != -1 ) &&  // Verifica que haya un punto
            (charCode < 48 || charCode > 57) // Permite solo numeros
            )
            return false;

        return ist > 1 ? false : true;
    });
         
})()