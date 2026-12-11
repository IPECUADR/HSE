
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title>HSE | Campaña de Seguridad</title>
    <link rel="icon" type="../IMAGE/kdeValores.png" href="https://kluane.itdospuntocero.net/PTH/IMG/kdeValores.png" />
    <link rel="stylesheet" href="../css/home.css">
 

</head>

<body>

<div class="card card-registro">

    <!-- ENCABEZADO -->

    <div class="header-navidad">

        <div class="logo-icon">
            <i class="bi bi-shield-check"></i>
        </div>

        <div class="header-info">

            <span class="header-subtitulo">
                Kluane Drilling Ecuador | HSE
            </span>

            <div class="titulo text-uppercase">
               Cuidarnos es el mejor regalo 
            </div>

            <div class="header-descripcion">
                Validación de conocimientos y compromiso con la seguridad
            </div>

        </div>

    </div>

    <div class="card-body p-4">

        <div class="aviso-datos mb-4">
            <strong>Autorización de Uso de Datos Personales</strong><br>

            Al ingresar tu información, autorizas a Kluane Drilling Ecuador a utilizar tus datos personales exclusivamente para gestionar tu participación en la campaña de seguridad «Reglas que salvan vidas».
        </div>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Número de Cédula
                </label>

                <input
                    type="text"
                    id="ci_colaborador"
                    class="form-control"
                    name="cedula"
                    maxlength="10"
                    inputmode="numeric"
                    placeholder="Ejemplo: 1712345678"
                    autocomplete="off"
                    required>

            </div>

            <div class="form-check mb-4">

                <input
                    class="form-check-input"
                    type="checkbox"
                    id="acepto"
                    required>

                <label class="form-check-label" for="acepto">
                    He leído y acepto el tratamiento de mis datos personales.
                </label>

            </div>

        </form>

        <button type="button" class="btn btn-registrar w-100" id="btn_validate">

            <i class="bi bi-check-circle-fill me-1"></i>
            Registrar Participación

        </button>

        <div class="footer-text">
            ¡Felices Fiestas! <i class="bi bi-stars"></i>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@4.1.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="../js/home.fn.js"></script>

</body>
</html>
