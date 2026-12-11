<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HSE | Campaña de Seguridad</title>
  <link rel="icon" type="../IMAGE/kdeValores.png" href="https://kluane.itdospuntocero.net/PTH/IMG/kdeValores.png" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../css/arbol.css" rel="stylesheet">
</head>
<body>

<div class="card card-arbol">



<!-- Encabezado institucional -->
<div class="header-navidad">

    <!-- Espacio reservado para logo -->
    <div class="header-logo">

        <!-- Cuando tengas el logo, descomenta esta línea -->
         <img src="https://kluane.itdospuntocero.net/PTH/IMG/kdeValores.png" alt="Kluane Drilling Ecuador"> 

        <span class="header-logo-placeholder">KLUANE</span>

    </div>

    <!-- Información principal -->
    <div class="header-contenido">

        <span class="header-etiqueta">
            Seguridad y prevención
        </span>

        <div class="titulo text-uppercase">
          CUIDARNOS ES EL MEJOR REGALO
        </div>

        <div class="header-descripcion">
            10 reglas, 10 decisiones seguras
        </div>

    </div>

    <!-- Periodo de campaña -->
    <div class="badge-fechas">
        <i class="bi bi-calendar-event"></i>
        <span>14 al 24 de diciembre</span>
    </div>

</div>


 


<!-- Barra superior de participante -->
<div class="user-bar">

    <div class="user-info">

        <div class="user-avatar">
            <i class="bi bi-person-fill"></i>
        </div>

        <div class="user-details">
            <span class="user-label">Participante</span>

            <strong class="user-name" id="nombreParticipante">
                <?php echo htmlspecialchars($usuario ?? '', ENT_QUOTES, 'UTF-8'); ?>
            </strong>

            <span class="user-ci" id="ciParticipante"></span>
        </div>

    </div>

    <a href="../public/web.php?ruta=Salir" class="btn-salir">
        <i class="bi bi-box-arrow-right"></i>
        <span>Salir</span>
    </a>

</div>


    <div class="card-body p-4 text-center">

        <!-- Árbol de Navidad con luces y bombillos -->
        <div class="tree-wrapper" id="tree">
            <svg viewBox="0 0 400 400" aria-hidden="true">
                <!-- Tronco -->
                <rect x="180" y="342" width="40" height="44" rx="4" fill="#8b5e3c"/>
                <!-- Cuerpo del árbol -->
                <path d="M200 32 L115 150 H148 L72 250 H112 L20 348 H380 L288 250 H328 L252 150 H285 Z" fill="#007b47"/>
                <path d="M200 32 L285 150 H252 L328 250 H288 L380 348 H200 Z" fill="#00663d"/>

                <!-- Guirnaldas -->
                <path class="guirnalda" d="M148 130 Q200 154 252 130"/>
                <path class="guirnalda" d="M106 212 Q200 246 294 212"/>
                <path class="guirnalda" d="M62 296 Q200 338 338 296"/>

                <!-- Foquitos parpadeantes -->
                <circle class="luz-arbol luz-roja" cx="164" cy="138" r="4.5"/>
                <circle class="luz-arbol luz-dorada" cx="236" cy="138" r="4.5"/>
                <circle class="luz-arbol luz-blanca" cx="136" cy="150" r="4"/>
                <circle class="luz-arbol luz-azul" cx="264" cy="150" r="4"/>

                <circle class="luz-arbol luz-dorada" cx="122" cy="218" r="4.5"/>
                <circle class="luz-arbol luz-roja" cx="200" cy="230" r="4.5"/>
                <circle class="luz-arbol luz-azul" cx="278" cy="218" r="4.5"/>
                <circle class="luz-arbol luz-blanca" cx="96" cy="248" r="4"/>
                <circle class="luz-arbol luz-roja" cx="304" cy="248" r="4"/>

                <circle class="luz-arbol luz-azul" cx="88" cy="306" r="4.5"/>
                <circle class="luz-arbol luz-blanca" cx="152" cy="322" r="4.5"/>
                <circle class="luz-arbol luz-dorada" cx="248" cy="322" r="4.5"/>
                <circle class="luz-arbol luz-roja" cx="312" cy="306" r="4.5"/>
                <circle class="luz-arbol luz-dorada" cx="48" cy="340" r="4"/>
                <circle class="luz-arbol luz-blanca" cx="352" cy="340" r="4"/>
            </svg>
       <div id="reglas_bombillos">
            <!-- 10 Bombillos + 1 Estrella superior -->
            <button type="button" class="bombillo bombillo-rojo" data-bombillo="1" data-dia="14" data-img="../img/regla-01.png" aria-label="Bombillo día 14">
                <span class="bombillo-numero">14</span>
            </button>
            <button type="button" class="bombillo bombillo-azul" data-bombillo="2" data-dia="15" data-img="../img/regla-02.png" aria-label="Bombillo día 15">
                <span class="bombillo-numero">15</span>
            </button>
            <button type="button" class="bombillo bombillo-dorado" data-bombillo="3" data-dia="16" data-img="../img/regla-03.png" aria-label="Bombillo día 16">
                <span class="bombillo-numero">16</span>
            </button>
            <button type="button" class="bombillo bombillo-dorado" data-bombillo="4" data-dia="17" data-img="../img/regla-04.png" aria-label="Bombillo día 17">
                <span class="bombillo-numero">17</span>
            </button>
            <button type="button" class="bombillo bombillo-rojo" data-bombillo="5" data-dia="18" data-img="../img/regla-05.png" aria-label="Bombillo día 18">
                <span class="bombillo-numero">18</span>
            </button>
            <button type="button" class="bombillo bombillo-azul" data-bombillo="6" data-dia="19" data-img="../img/regla-06.png" aria-label="Bombillo día 19">
                <span class="bombillo-numero">19</span>
            </button>
            <button type="button" class="bombillo bombillo-azul" data-bombillo="7" data-dia="20" data-img="../img/regla-07.png" aria-label="Bombillo día 20">
                <span class="bombillo-numero">20</span>
            </button>
            <button type="button" class="bombillo bombillo-rojo" data-bombillo="8" data-dia="21" data-img="../img/regla-08.png" aria-label="Bombillo día 21">
                <span class="bombillo-numero">21</span>
            </button>
            <button type="button" class="bombillo bombillo-dorado" data-bombillo="9" data-dia="22" data-img="../img/regla-09.png" aria-label="Bombillo día 22">
                <span class="bombillo-numero">22</span>
            </button>
            <button type="button" class="bombillo bombillo-rojo" data-bombillo="10" data-dia="23" data-img="../img/regla-10.png" aria-label="Bombillo día 23">
                <span class="bombillo-numero">23</span>
            </button>
            <button type="button" class="bombillo estrella" data-bombillo="11" data-dia="24" aria-label="Estrella día 24">
                <span class="bombillo-numero">★</span>
            </button>
     </div>       
        </div>

        <!-- Barra de progreso visual -->
        <div class="bg-light rounded-4 p-3 border text-start">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold text-dark" id="progressText">0 de 10 retos completados</span>
                <span class="badge bg-success rounded-pill" id="progressPercent">0%</span>
            </div>
            <div class="progress mb-2">
                <div class="progress-bar" id="progressBar" role="progressbar"></div>
            </div>
            <p class="small text-muted mb-0 text-center">
                Selecciona un bombillo, raspa la tarjeta para descubrir la imagen y conoce la regla del día.
            </p>
        </div>

        <div class="footer-text">
            Cuidarnos es el mejor regalo · ¡Felices Fiestas! 🎄✨
        </div>
    </div>
</div>

<!-- Modal Raspa y Gana (Paso 1: Raspar -> Paso 2: Imagen -> Paso 3: Regla) -->
<div class="modal fade" id="modalRaspa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow">

            <div class="modal-header modal-header-navidad">
                <h5 class="modal-title fw-bold" id="modalTituloFecha">
                    <i class="bi bi-gift-fill me-1"></i> Reto del día
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body p-4 text-center">

                <!-- 1. ZONA DE RASPADO + IMAGEN DETRÁS -->
                <div class="scratch-box mb-3" id="scratchBox">

                    <!-- 2. CONTENEDOR DE LA IMAGEN (sale al raspar) -->
                    <div class="reveal-imagen" id="contenedorImagen">
                        <img id="reglaImagen" src="" alt="Imagen de la regla" class="d-none">
                        <div class="imagen-placeholder" id="imagenPlaceholder">
                            <i class="bi bi-shield-check"></i>
                            <span>Imagen de la regla</span>
                        </div>
                    </div>

                    <!-- Capa plateada para raspar -->
                    <canvas id="scratchCanvas"></canvas>
                </div>

                <!-- Indicador mientras no se ha raspado -->
                <div id="scratchControls" class="mb-2">
                    <p class="small text-muted mb-2">
                        <i class="bi bi-hand-index-thumb"></i> Desliza el mouse o tu dedo sobre la superficie plateada.
                    </p>
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" id="btnRevelar">
                        Descubrir sin raspar
                    </button>
                </div>

                <!-- 3. CONTENEDOR DE LA REGLA (aparece después de la imagen) -->
                <div class="reveal-regla d-none" id="contenedorRegla">
                    <div class="regla-card mb-3">
                        <span class="regla-etiqueta" id="reglaEtiqueta">Regla descubierta</span>
                        <h4 class="regla-titulo mb-1" id="reglaTitulo">Título de la regla</h4>
                     
                    </div>

                    <!-- Formulario visual del compromiso (sin acción todavía; lo conecta el backend) -->
                    <form id="formCompromiso" class="text-start">
                        <input type="hidden" name="FK_regla" id="inputFkRegla">

                        <div class="mb-3">
                            <label for="inputCompromiso" class="form-label fw-semibold">
                                Tu compromiso de seguridad
                            </label>
                            <textarea
                                class="form-control"
                                id="inputCompromiso"
                                name="compromiso_rp"
                                rows="3"
                                maxlength="900"
                                placeholder="Escribe aquí tu compromiso..."
                                required></textarea>
                        </div>

                        <button type="submit" class="btn btn-navidad w-100" id="btnGuardar">
                            <i class="bi bi-check-circle-fill me-1"></i> Guardar Compromiso
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>




<div class="modal fade" id="modalCompromiso" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content modal-compromiso">

            <!-- ENCABEZADO -->
            <div class="modal-header modal-compromiso-header">

                <div>
                    <div class="small text-uppercase opacity-75 mb-1">
                        Reglas que salvan vidas
                    </div>

                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-shield-check me-2"></i>
                        Mi compromiso de seguridad
                    </h5>
                </div>

                <button type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <!-- CONTENIDO -->
            <div class="modal-body p-4">

                <!-- IMAGEN -->
                <div class="compromiso-imagen-container mb-4">

                    <img id="imagenCompromiso"
                        src=""
                        alt="Imagen de la regla de seguridad"
                        class="compromiso-imagen">

                </div>

                <!-- COMPROMISO -->
                <div class="compromiso-contenedor">

                    <div class="compromiso-etiqueta" >
                        <i class="bi bi-chat-square-quote-fill me-2"></i>
                           <span id="etiquetaCompromiso">Regla no disponible</span>
                    </div>

                    <div id="textoCompromiso" class="compromiso-texto">
                        <!-- Compromiso dinámico -->
                    </div>

                </div>

                <!-- FECHA -->
                <div class="compromiso-fecha mt-4">

                    <div class="compromiso-fecha-icono">
                        <i class="bi bi-calendar-check"></i>
                    </div>

                    <div>
                        <div class="small text-muted">
                            Fecha de registro
                        </div>

                        <div id="fechaCompromiso" class="fw-bold">
                            <!-- Fecha dinámica -->
                        </div>
                    </div>

                </div>

                <!-- MENSAJE FINAL -->
                <div class="compromiso-mensaje mt-4">
                    <i class="bi bi-heart-fill me-2"></i>
                    Mi seguridad y la de mis compañeros es mi compromiso.
                </div>

            </div>

            <!-- PIE -->
            <div class="modal-footer border-0 px-4 pb-4">

                <button type="button"
                    class="btn btn-cerrar-compromiso"
                    data-bs-dismiss="modal">

                    <i class="bi bi-check-circle me-2"></i>
                    Entendido

                </button>

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@4.1.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../js/arbol.js"></script>
<script src="../js/sesion.fn.js"></script>
</body>
</html>