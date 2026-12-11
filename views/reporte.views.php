<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel HSE | Registros de Compromisos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../css/reporte.css" rel="stylesheet">
</head>
<body>

<div class="container py-4">
    <div class="card card-panel">

        <!-- Encabezado institucional (mismo estilo que home.views.php) -->
        <div class="header-panel">
            <div class="header-izquierda">
                <div class="header-logo">
                    <img src="https://kluane.itdospuntocero.net/PTH/IMG/kdeValores.png" alt="Kluane Drilling Ecuador">
                </div>
                <div class="header-info">
                    <span class="header-subtitulo">Kluane Drilling Ecuador | Panel HSE</span>
                    <h1 class="titulo text-uppercase mb-0">Registros · Reglas que salvan vidas</h1>
                    <div class="header-descripcion">
                        Seguimiento de participación y compromisos · 14 al 24 de diciembre
                    </div>
                </div>
            </div>

            <div class="header-acciones">
                <a href="../public/web.php?ruta=arbol" class="btn-header btn-header-outline">
                    <i class="bi bi-tree-fill"></i>
                    <span>Ver Árbol</span>
                </a>
                <a href="../public/web.php?ruta=Salir" class="btn-header btn-header-solid">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Salir</span>
                </a>
            </div>
        </div>

        <!-- Barra de encargado -->
        <div class="admin-bar">
            <div class="admin-info">
                <div class="admin-avatar">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <div>
                    <span class="admin-label">Vista de Seguimiento</span>
                    <strong class="admin-name" id="nombreEncargado">Encargado HSE</strong>
                </div>
            </div>
            <span class="badge-periodo">
                <i class="bi bi-calendar-event me-1"></i> Campaña Activa
            </span>
        </div>

        <div class="card-body p-4">

            <!-- Tarjetas KPI -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="kpi-card kpi-azul">
                        <div class="kpi-icon"><i class="bi bi-people-fill"></i></div>
                        <div>
                            <span class="kpi-label">Participantes</span>
                            <div class="kpi-value" id="totalParticipantes">0</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="kpi-card kpi-verde">
                        <div class="kpi-icon"><i class="bi bi-check2-circle"></i></div>
                        <div>
                            <span class="kpi-label">Ejecutados</span>
                            <div class="kpi-value" id="totalCompromisos">0</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="kpi-card kpi-dorado">
                        <div class="kpi-icon"><i class="bi bi-star-fill"></i></div>
                        <div>
                            <span class="kpi-label">Árboles Completos</span>
                            <div class="kpi-value" id="totalCompletos">0</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="kpi-card kpi-rojo">
                        <div class="kpi-icon"><i class="bi bi-graph-up-arrow"></i></div>
                        <div>
                            <span class="kpi-label">Avance General</span>
                            <div class="kpi-value" id="porcentajeAvance">0%</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Barra de filtros y acciones -->
            <div class="filtros-box mb-4">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-4 col-lg-3">
                        <label for="filtroBuscar" class="form-label">Buscar colaborador</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" class="form-control" id="filtroBuscar" placeholder="Nombre o cédula...">
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <label for="filtroRegla" class="form-label">Regla</label>
                        <select class="form-select form-select-sm" id="filtroRegla">
                            <option value="">Todas las reglas</option>
                            <option value="1">Regla 1</option>
                            <option value="2">Regla 2</option>
                            <option value="3">Regla 3</option>
                            <option value="4">Regla 4</option>
                            <option value="5">Regla 5</option>
                            <option value="6">Regla 6</option>
                            <option value="7">Regla 7</option>
                            <option value="8">Regla 8</option>
                            <option value="9">Regla 9</option>
                            <option value="10">Regla 10</option>
                            <option value="11">Estrella (Final)</option>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                        <label for="filtroEstado" class="form-label">Estado</label>
                        <select class="form-select form-select-sm" id="filtroEstado">
                            <option value="">Todos</option>
                            <option value="EJECUTADO">Ejecutado</option>
                            <option value="PENDIENTE">Pendiente</option>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-md-6 col-lg-2">
                        <label for="filtroFecha" class="form-label">Fecha</label>
                        <input type="date" class="form-control form-control-sm" id="filtroFecha">
                    </div>

                    <div class="col-12 col-sm-6 col-md-6 col-lg-2 d-grid">
                        <button type="button" class="btn btn-sm btn-exportar" id="btnExportar">
                            <i class="bi bi-file-earmark-excel-fill me-1"></i> Exportar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tabla de registros -->
            <div class="table-responsive tabla-wrapper">
                <table class="table table-hover align-middle mb-0" id="tablaRegistros">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cédula</th>
                            <th>Participante</th>
                            <th>Regla</th>
                            <th>Estado</th>
                            <th>Compromiso registrado</th>
                            <th>Fecha registro</th>
                            <th class="text-center">Ver</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyRegistros">
                        <!-- Filas de muestra -->
                        <tr>
                            <td class="text-muted fw-semibold">1</td>
                            <td><span class="badge-ci">1712345678</span></td>
                            <td class="fw-semibold text-dark">Nombre del Participante</td>
                            <td><span class="badge-regla">Regla 1</span></td>
                            <td><span class="badge-estado estado-ejecutado">Ejecutado</span></td>
                            <td class="col-compromiso">Texto del compromiso registrado por el colaborador...</td>
                            <td class="small text-muted">14/12/2026 08:30</td>
                            <td class="text-center">
                                <button type="button" class="btn-ver" data-bs-toggle="modal" data-bs-target="#modalDetalle" title="Ver compromiso completo">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">2</td>
                            <td><span class="badge-ci">1798765432</span></td>
                            <td class="fw-semibold text-dark">Colaborador de Ejemplo</td>
                            <td><span class="badge-regla">Regla 2</span></td>
                            <td><span class="badge-estado estado-pendiente">Pendiente</span></td>
                            <td class="col-compromiso text-muted fst-italic">Sin compromiso registrado aún</td>
                            <td class="small text-muted">—</td>
                            <td class="text-center">
                                <button type="button" class="btn-ver" data-bs-toggle="modal" data-bs-target="#modalDetalle" title="Ver detalle">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pie de tabla -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 small text-muted">
                <div id="contadorRegistros">Mostrando 0 registros</div>
                <div class="footer-marca">Kluane Drilling Ecuador · Campaña HSE</div>
            </div>

            <!-- Estado vacío -->
            <div class="estado-vacio d-none" id="sinRegistros">
                <i class="bi bi-inbox fs-2 d-block mb-1"></i>
                No se encontraron registros con los filtros seleccionados.
            </div>

        </div>
    </div>
</div>

<!-- Modal para ver el compromiso completo -->
<div class="modal fade" id="modalDetalle" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow">
            <div class="modal-header modal-header-panel">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-card-text me-1"></i> Detalle del Registro
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <small class="text-muted d-block">Participante</small>
                        <strong class="text-dark" id="detalleNombre">Nombre del Participante</strong>
                        <span class="text-muted small d-block" id="detalleCi">CI: 1712345678</span>
                    </div>
                    <span class="badge-estado estado-ejecutado" id="detalleEstado">Ejecutado</span>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Regla</small>
                    <span class="badge-regla" id="detalleRegla">Regla 1</span>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Compromiso registrado</small>
                    <div class="detalle-compromiso-box" id="detalleCompromiso">
                        Aquí se mostrará el texto completo del compromiso registrado por el colaborador.
                    </div>
                </div>

                <div class="text-end small text-muted" id="detalleFecha">
                    <i class="bi bi-clock me-1"></i> 14/12/2026 08:30
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@4.1.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>