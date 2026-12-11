window.addEventListener("keydown", function(e) {

    if (e.key === 'Enter') {
        e.preventDefault();
        validar_ci();
    }

});


// VALIDAR CON BOTÓN
$('#btn_validate').click(function() {
    validar_ci();
});


// FUNCIÓN DE VALIDACIÓN
// FUNCIÓN DE VALIDACIÓN
function validar_ci() {

    let ci = $('#ci_colaborador').val().trim();

    if (!ci) {
        mensaje('warning', 'Ingrese el número de cédula del colaborador');
        $('#ci_colaborador').focus();
        return;
    }

    if (!/^\d{10}$/.test(ci)) {
        mensaje('warning', 'Ingrese una cédula válida de 10 dígitos');
        $('#ci_colaborador').focus();
        return;
    }

    // VALIDAR AUTORIZACIÓN DE DATOS
    if (!$('#acepto').is(':checked')) {
        mensaje('warning', 'Debe aceptar el uso de sus datos personales para participar en la campaña');
        $('#acepto').focus();
        return;
    }

    login_consulta(ci);

}




function login_consulta(ci) {

    $.post(
        'https://kluane.itdospuntocero.net/ROLES/api/clbr.php',
        { ci: ci },
        function(json) {

            if (json.err) {
                mensaje('warning', json.msg);
                return;
            }

            // Crear sesión local en KLUSSA
            $.post(
                '../db/sesion.php',
                {
                    PK_persona: json.data.PK_persona,
                    usuario: json.data.nm,
                    ci: json.data.ci_p
                },
                function(resp) {

                    if (resp.err) {
                        mensaje('warning', resp.msg);
                        return;
                    }

                    window.location.href = '../public/web.php?ruta=arbol';

                },
                'json'
            ).fail(function(xhr) {

                console.error(xhr.responseText);
                mensaje('error', 'No se pudo iniciar la sesión local');

            });

        },
        'json'

    ).fail(function(xhr) {

        console.error(xhr.responseText);
        mensaje('error', 'Error al consultar ROLES');

    });

}





  function mensaje(icon, msg){

    Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
        }).fire({
        icon: icon,
        title: msg
        });



  }