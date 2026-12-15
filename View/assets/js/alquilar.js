$(function () {

    // Consulta el precio de la casa seleccionada mediante AJAX
    $('#IdCasa').on('change', function () {
        const idCasa = $(this).val();

        $('#PrecioCasa').val('');
        $('#errorPrecio').text('');

        if (idCasa === '') {
            return;
        }

        $.ajax({
            url: '../../Controller/CasasController.php',
            type: 'GET',
            dataType: 'json',
            data: {
                accion: 'precio',
                idCasa: idCasa
            },
            success: function (response) {
                const precio = Math.round(parseFloat(response.precio));
                $('#PrecioCasa').val('₡' + precio.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
            },
            error: function () {
                $('#errorPrecio').text('No se pudo obtener el precio de la casa seleccionada.');
            }
        });
    });

    // Validaciones del formulario antes de enviarlo al controlador
    $('#formAlquiler').validate({
        rules: {
            IdCasa: { required: true },
            UsuarioAlquiler: {
                required: true,
                maxlength: 30,
                normalizer: function (value) {
                    return value.trim();
                }
            }
        },
        messages: {
            IdCasa: { required: 'Debe seleccionar una casa' },
            UsuarioAlquiler: {
                required: 'El usuario del alquiler es obligatorio',
                maxlength: 'El usuario no puede superar los 30 caracteres'
            }
        },
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        highlight: function (element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        }
    });

});
