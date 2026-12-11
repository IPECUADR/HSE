document.addEventListener('DOMContentLoaded', () => {
    const bombillos = document.querySelectorAll('.bombillo');
    const modalEl = document.getElementById('modalRaspa');
    const modalBootstrap = new bootstrap.Modal(modalEl);

    const canvas = document.getElementById('scratchCanvas');
    const scratchBox = document.getElementById('scratchBox');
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

    function obtenerContexto() {
        if (!canvas || typeof canvas.getContext !== 'function') return null;
        return canvas.getContext('2d');
    }

    // 1. Preparar el modal en estado inicial (sin raspar)
    function reiniciarModal(dia, numeroBombillo) {
        clearTimeout(timerRegla);
        raspando = false;
        yaRevelado = false;
        ultimoPunto = null;

        modalTituloFecha.innerHTML = `<i class="bi bi-gift-fill me-1"></i> ${dia} de diciembre`;
        const inputFk = document.getElementById('inputFkRegla');
        if (inputFk) inputFk.value = numeroBombillo;

        if (canvas) canvas.classList.remove('d-none', 'oculto');
        if (scratchControls) scratchControls.classList.remove('d-none');
        if (contenedorImagen) contenedorImagen.classList.remove('animar-pop');
        if (contenedorRegla) contenedorRegla.classList.add('d-none');
    }

    // 2. Dibujar la superficie plateada para raspar
    function pintarCapaRaspado() {
        const ctx = obtenerContexto();
        if (!ctx || !canvas) return;

        const ancho = (scratchBox && scratchBox.clientWidth) ? scratchBox.clientWidth : 400;
        const alto  = (scratchBox && scratchBox.clientHeight) ? scratchBox.clientHeight : 220;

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
        ctx.fillText('Descubre la imagen y la regla', ancho / 2, alto / 2 + 22);
    }

    // 3. Acción de raspar con mouse o dedo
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
        ctx.moveTo(ultimoPunto ? ultimoPunto[0] : x, ultimoPunto ? ultimoPunto[1] : y);
        ctx.lineTo(x + 0.1, y + 0.1);
        ctx.stroke();
        ultimoPunto = [x, y];

        const pixeles = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
        let borrados = 0;
        const muestra = pixeles.length / 64;

        for (let i = 3; i < pixeles.length; i += 64) {
            if (pixeles[i] === 0) borrados++;
        }

        if (muestra > 0 && (borrados / muestra) > 0.40) {
            revelarSecuencia();
        }
    }

    // 4. Secuencia visual: quita la capa -> resalta la IMAGEN -> luego muestra la REGLA
    function revelarSecuencia() {
        if (yaRevelado) return;
        yaRevelado = true;

        if (canvas) canvas.classList.add('oculto');
        if (scratchControls) scratchControls.classList.add('d-none');
        if (contenedorImagen) contenedorImagen.classList.add('animar-pop');

        timerRegla = setTimeout(() => {
            if (canvas) canvas.classList.add('d-none');
            if (contenedorRegla) contenedorRegla.classList.remove('d-none');
        }, 500);
    }

    // Abrir modal al hacer clic en cualquier bombillo
    bombillos.forEach(btn => {
        btn.addEventListener('click', () => {
            reiniciarModal(btn.dataset.dia, btn.dataset.bombillo);
            modalBootstrap.show();
            setTimeout(() => {
                if (!yaRevelado) pintarCapaRaspado();
            }, 150);
        });
    });

    modalEl.addEventListener('shown.bs.modal', () => {
        if (!yaRevelado) pintarCapaRaspado();
    });

    modalEl.addEventListener('hidden.bs.modal', () => {
        clearTimeout(timerRegla);
    });

    if (canvas) {
        canvas.addEventListener('pointerdown', e => {
            raspando = true;
            ultimoPunto = null;
            canvas.setPointerCapture(e.pointerId);
            raspar(e);
        });

        canvas.addEventListener('pointermove', e => {
            if (raspando && !yaRevelado) raspar(e);
        });

        const soltar = () => {
            raspando = false;
            ultimoPunto = null;
        };
        canvas.addEventListener('pointerup', soltar);
        canvas.addEventListener('pointercancel', soltar);
    }

    if (btnRevelar) {
        btnRevelar.addEventListener('click', revelarSecuencia);
    }

    if (formCompromiso) {
        formCompromiso.addEventListener('submit', e => {
            e.preventDefault();
        });
    }
});