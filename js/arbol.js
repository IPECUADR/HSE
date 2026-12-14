
$(document).ready(function () {
    carga_bombillos_p();
});


// =============================================
// CARGAR BOMBILLOS DINÁMICAMENTE
// =============================================





function carga_bombillos_p() {

    $('#reglas_bombillos').empty();

    let dia = 0;
    let total = 0;
    let compromisos = 0;

    let colores = [
        'bombillo-rojo',
        'bombillo-azul',
        'bombillo-dorado'
    ];

    $.post('../db/cg_bombillos_p.php', function (r) {

        console.log('Respuesta PHP:', r);

        if (r.err) {
            mensaje('warning', r.msg || 'No se pudieron cargar los bombillos');
            return;
        }

        $.each(r, function (i, item) {

            if (i !== 'err') {

                dia++;
                total++;

                // CONTAR COMPROMISOS
                if (item.status_rp == 2) {
                    compromisos++;
                }

                // COLOR ALEATORIO
                let color = colores[Math.floor(Math.random() * colores.length)];

                // ESTADO VISUAL
                let estado = '';

                if (item.status_rp == 2) {
                    estado = color + ' bombillo-invertido';
                } else {
                    estado = color;
                }

                // CONSERVAR IMAGEN PARA EL MODAL
                let imagen = item.img_regla || '';

                // CREAR BOMBILLO
                let $bombillo = $(`
                    <button type="button"
                        class="bombillo ${estado}">

                        <span class="bombillo-numero">${dia}</span>

                    </button>
                `);

                // ASIGNAR ATRIBUTOS DATA
                $bombillo.attr({

                    'data-bombillo': item.id,
                    'data-dia': dia,
                    'data-regla': item.regla_text || '',
                    'data-fecha': item.fc_aut_rg_rp || '',
                    'data-img': imagen,
                    'data-estado': item.status_rp ?? '',
                    'data-compromiso': item.compromiso_rp || '',

                    'aria-label': 'Bombillo día ' + dia

                });

                // IMAGEN COMO FONDO SOLO PARA ESTADO 2
                if (item.status_rp == 2 && imagen !== '') {

                    $bombillo.css({
                        'background-image': 'url("' + imagen + '")',
                        'background-size': 'cover',
                        'background-position': 'center',
                        'background-repeat': 'no-repeat'
                    });

                }

                // AGREGAR AL ÁRBOL
                $('#reglas_bombillos').append($bombillo);

                // DEPURACIÓN
                console.log({
                    dia: dia,
                    id: item.id,
                    estado: item.status_rp,
                    imagen: imagen
                });

            }

        });

        // ACTUALIZAR PROGRESO
        actualizar_progreso(total, 0, compromisos);

        console.log({
            total: total,
            compromisos: compromisos,
            pendientes: total - compromisos
        });

    }, 'json').fail(function (xhr, status, error) {

        console.error('Error AJAX:', error);
        console.error(xhr.responseText);

        mensaje('error', 'Error al cargar los bombillos');

    });

}


// ==========================================
// ABRIR MODAL AL SELECCIONAR UN BOMBILLO
// ==========================================

$(document)
    .off('click', '#reglas_bombillos .bombillo')
    .on('click', '#reglas_bombillos .bombillo', function () {

        let btn = this;

        // RECUPERAR DATOS DEL BOMBILLO
        let dia = btn.dataset.dia;
        let id = btn.dataset.bombillo;
        let imagen = btn.dataset.img || '';

        console.log('DATOS DEL MODAL:', {
            dia: dia,
            id: id,
            imagen: imagen
        });

        // CARGAR IMAGEN EN EL MODAL
        if (imagen !== '') {

            $('#reglaImagen').attr('src', imagen);

        } else {

            $('#reglaImagen').removeAttr('src');

        }

  

        // MOSTRAR MODAL
        bootstrap.Modal
            .getOrCreateInstance(document.getElementById('modalRaspa'))
            .show();

    });



// ACTUALIZAR BARRA DE PROGRESO
function actualizar_progreso(total, completados, compromisos) {

    let atendidos = completados + compromisos;

    let porcentaje = total > 0
        ? Math.round((atendidos / total) * 100)
        : 0;

    $('#progressText').text(
        `${atendidos} de ${total} retos atendidos`
    );

    $('#progressPercent').text(`${porcentaje}%`);

    $('#progressBar')
        .css('width', porcentaje + '%')
        .attr('aria-valuenow', porcentaje)
        .attr('aria-valuemin', 0)
        .attr('aria-valuemax', 100);
}

// =============================================
// MODAL Y RASPADO
// =============================================

document.addEventListener('DOMContentLoaded', () => {

    const contenedorBombillos = document.getElementById('reglas_bombillos');

    const modalEl = document.getElementById('modalRaspa');
    const modalBootstrap = new bootstrap.Modal(modalEl);

    const canvas = document.getElementById('scratchCanvas');
    const scratchBox = document.getElementById('scratchBox');

    const modalCompromisoEl = document.getElementById('modalCompromiso');
   const modalCompromiso = new bootstrap.Modal(modalCompromisoEl);

    const modalTituloFecha = document.getElementById('modalTituloFecha');
    const contenedorImagen = document.getElementById('contenedorImagen');
    const scratchControls = document.getElementById('scratchControls');
    const contenedorRegla = document.getElementById('contenedorRegla');

    const btnRevelar = document.getElementById('btnRevelar');
    const formCompromiso = document.getElementById('formCompromiso');

    let raspando = false;
    let yaRevelado = false;
    let ultimoPunto = null;
    let timerRegla = null;


    // =============================================
    // CONTEXTO DEL CANVAS
    // =============================================

    function obtenerContexto() {

        if (!canvas || typeof canvas.getContext !== 'function') {
            return null;
        }

        return canvas.getContext('2d');
    }


    // =============================================
    // REINICIAR MODAL
    // =============================================

    function reiniciarModal(dia, numeroBombillo, rutaImg, regla) {

        clearTimeout(timerRegla);

        raspando = false;
        yaRevelado = false;
        ultimoPunto = null; 

        modalTituloFecha.innerHTML = `
            <i class="bi bi-gift-fill me-1"></i>
            ${dia} de Campaña de Seguridad 2026
        `;

        const inputFk = document.getElementById('inputFkRegla');

        if (inputFk) {
            inputFk.value = numeroBombillo;
        }

        // Imagen de la regla
        const imgEl = document.getElementById('reglaImagen');
        const placeholderEl = document.getElementById('imagenPlaceholder');

        document.getElementById('reglaTitulo').textContent = regla || 'Regla de seguridad';

        if (imgEl && rutaImg) {

            imgEl.src = rutaImg;
            imgEl.classList.remove('d-none');

            if (placeholderEl) {
                placeholderEl.classList.add('d-none');
            }

        } else if (imgEl) {

            imgEl.src = '';
            imgEl.classList.add('d-none');

            if (placeholderEl) {
                placeholderEl.classList.remove('d-none');
            }

        }

        if (canvas) {
            canvas.classList.remove('d-none', 'oculto');
        }

        if (scratchControls) {
            scratchControls.classList.remove('d-none');
        }

        if (contenedorImagen) {
            contenedorImagen.classList.remove('animar-pop');
        }

        if (contenedorRegla) {
            contenedorRegla.classList.add('d-none');
        }

    }


    // =============================================
    // PINTAR CAPA DE RASPADO
    // =============================================

    function pintarCapaRaspado() {

        const ctx = obtenerContexto();

        if (!ctx || !canvas) return;

        const ancho = (scratchBox && scratchBox.clientWidth)
            ? scratchBox.clientWidth
            : 400;

        const alto = (scratchBox && scratchBox.clientHeight)
            ? scratchBox.clientHeight
            : 220;

        canvas.width = ancho;
        canvas.height = alto;

        ctx.globalCompositeOperation = 'source-over';

        const grad = ctx.createLinearGradient(0, 0, ancho, alto);

        grad.addColorStop(0, '#9aa5b1');
        grad.addColorStop(0.5, '#e6ebef');
        grad.addColorStop(1, '#8c98a4');

        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, ancho, alto);

        ctx.fillStyle = '#003366';
        ctx.textAlign = 'center';
        ctx.font = 'bold 24px Segoe UI';

        ctx.fillText('RASPA AQUÍ', ancho / 2, alto / 2 - 4);

        ctx.font = '14px Segoe UI';

        ctx.fillText(
            'Descubre la imagen y la regla',
            ancho / 2,
            alto / 2 + 22
        );

    }


    // =============================================
    // RASPAR CON MOUSE O DEDO
    // =============================================

    function raspar(e) {

        if (yaRevelado || !canvas) return;

        const ctx = obtenerContexto();

        if (!ctx) return;

        const rect = canvas.getBoundingClientRect();

        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        ctx.globalCompositeOperation = 'destination-out';

        ctx.lineWidth = 42;
        ctx.lineCap = 'round';

        ctx.beginPath();

        ctx.moveTo(
            ultimoPunto ? ultimoPunto[0] : x,
            ultimoPunto ? ultimoPunto[1] : y
        );

        ctx.lineTo(x + 0.1, y + 0.1);

        ctx.stroke();

        ultimoPunto = [x, y];

        // Porcentaje de superficie borrada
        const pixeles = ctx.getImageData(
            0,
            0,
            canvas.width,
            canvas.height
        ).data;

        let borrados = 0;

        const muestra = pixeles.length / 64;

        for (let i = 3; i < pixeles.length; i += 64) {

            if (pixeles[i] === 0) {
                borrados++;
            }

        }

        if (muestra > 0 && (borrados / muestra) > 0.40) {
            revelarSecuencia();
        }

    }


    // =============================================
    // REVELAR IMAGEN Y REGLA
    // =============================================

    function revelarSecuencia() {

        if (yaRevelado) return;

        yaRevelado = true;

        if (canvas) {
            canvas.classList.add('oculto');
        }

        if (scratchControls) {
            scratchControls.classList.add('d-none');
        }

        if (contenedorImagen) {
            contenedorImagen.classList.add('animar-pop');
        }

        timerRegla = setTimeout(() => {

            if (canvas) {
                canvas.classList.add('d-none');
            }

            if (contenedorRegla) {
                contenedorRegla.classList.remove('d-none');
            }

        }, 500);

    }


    // =============================================
    // EVENTO DINÁMICO DE LOS BOMBILLOS
    // =============================================

if (contenedorBombillos) {

    contenedorBombillos.addEventListener('click', function (e) {

        const btn = e.target.closest('.bombillo');

        if (!btn || !contenedorBombillos.contains(btn)) return;

        let estado = btn.dataset.estado;

        // ESTADO 2: mostrar modal de compromiso
            if (estado == 2) {

                document.getElementById('textoCompromiso').textContent =
                    btn.dataset.compromiso || 'No se encontró el compromiso registrado.';

                document.getElementById('imagenCompromiso').src =
                    btn.dataset.img || '';

                document.getElementById('fechaCompromiso').textContent =
                    btn.dataset.fecha || 'Fecha no disponible';
                
                document.getElementById('etiquetaCompromiso').textContent =
                btn.dataset.regla || 'Regla no disponible';

                modalCompromiso.show();

                return;
            }
                    // RESTO DE ESTADOS: modal de raspado
        reiniciarModal(
            btn.dataset.dia,
            btn.dataset.bombillo,
            btn.dataset.img, 
            btn.dataset.regla

        );

        modalBootstrap.show();

        setTimeout(() => {

            if (!yaRevelado) {
                pintarCapaRaspado();
            }

        }, 150);

    });

}

    // =============================================
    // EVENTOS DEL MODAL
    // =============================================

    modalEl.addEventListener('shown.bs.modal', () => {

        if (!yaRevelado) {
            pintarCapaRaspado();
        }

    });

    modalEl.addEventListener('hidden.bs.modal', () => {

        clearTimeout(timerRegla);

        raspando = false;
        ultimoPunto = null;

    });


    // =============================================
    // EVENTOS DEL CANVAS
    // =============================================

    if (canvas) {

        canvas.addEventListener('pointerdown', e => {

            raspando = true;
            ultimoPunto = null;

            canvas.setPointerCapture(e.pointerId);

            raspar(e);

        });

        canvas.addEventListener('pointermove', e => {

            if (raspando && !yaRevelado) {
                raspar(e);
            }

        });

        const soltar = () => {

            raspando = false;
            ultimoPunto = null;

        };

        canvas.addEventListener('pointerup', soltar);
        canvas.addEventListener('pointercancel', soltar);

    }


    // =============================================
    // BOTÓN REVELAR
    // =============================================

    if (btnRevelar) {

        btnRevelar.addEventListener('click', revelarSecuencia);

    }


    // =============================================
    // FORMULARIO DE COMPROMISO
    // =============================================

    if (formCompromiso) {

        formCompromiso.addEventListener('submit', e => {

            e.preventDefault();

        });

    }

});


$('#btnGuardar').click(function (e) {

    e.preventDefault();

    let com = $('#inputCompromiso').val().trim();
    let fk_regla = $('#inputFkRegla').val();

    console.log('Compromiso:', fk_regla, com);
    if (com == '') {
        mensaje('warning', 'Por favor, ingresa un compromiso antes de guardar.');
        $('#inputCompromiso').focus();
        return;
    }

    $.post('../db/guardar_compromiso.php', {

        compromiso: com,
        fk_regla: fk_regla

    }, function (r) {

        console.log(r);

        if (r.err) {
            mensaje('warning', r.msg || 'No se pudo guardar el compromiso');
            return;
        }

        mensaje('success', r.msg || 'Compromiso guardado correctamente');

        $('#formCompromiso')[0].reset();

        $('#modalRaspa').modal('hide');

        // Actualizar bombillos
        carga_bombillos_p();

    }, 'json').fail(function (xhr, status, error) {

        console.error(error);
        console.error(xhr.responseText);

        mensaje('error', 'Error al guardar el compromiso');

    });

});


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