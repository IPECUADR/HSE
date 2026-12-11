$(document).ready(function() {
    validar_sesion();
});
function validar_sesion() {

    $.ajax({
        url: '../db/v_sesion.php',
        type: 'POST',
        dataType: 'json',

        success: function(response) {

            if (response.err) {

                mensaje('warning', 'Tu sesión ha expirado. Inicia sesión nuevamente.');

                setTimeout(function() {
                    window.location.href = 'index.php';
                }, 1000);

                return;
            }

            console.log('Sesión activa:', response.data);
        },

        error: function(xhr) {

            console.error('Error al validar sesión:', xhr.responseText);

            mensaje('error', 'No se pudo validar la sesión');

        }
    });

}
