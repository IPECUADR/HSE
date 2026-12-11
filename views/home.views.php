<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Registro de Participante</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

:root{
    --color-principal:#003366;
    --color-secundario:#0056b3;
    --color-navidad:#c8102e;
    --color-dorado:#d4af37;
}

body{
    min-height:100vh;
    background:
        linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.45)),
        url('https://images.unsplash.com/photo-1543589077-47d81606c1bf?q=80&w=1920') center/cover;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
    font-family:'Segoe UI',sans-serif;
}

.card-registro{
    width:100%;
    max-width:550px;
    border:none;
    border-radius:25px;
    overflow:hidden;
    backdrop-filter:blur(8px);
    background:rgba(255,255,255,.96);
    box-shadow:0 15px 35px rgba(0,0,0,.25);
}

.header-navidad{
    background:linear-gradient(
        135deg,
        var(--color-principal),
        var(--color-secundario)
    );
    color:white;
    text-align:center;
    padding:30px 20px;
    position:relative;
}

.header-navidad::before{
    content:"🎄";
    position:absolute;
    left:20px;
    top:15px;
    font-size:30px;
}

.header-navidad::after{
    content:"⭐";
    position:absolute;
    right:20px;
    top:15px;
    font-size:28px;
}

.logo-icon{
    font-size:55px;
    color:#fff;
    margin-bottom:10px;
}

.titulo{
    font-size:1.6rem;
    font-weight:700;
    margin-bottom:5px;
}

.subtitulo{
    opacity:.9;
    font-size:.95rem;
}

.form-label{
    font-weight:600;
    color:#444;
}

.form-control{
    border-radius:12px;
    padding:12px;
}

.form-control:focus{
    box-shadow:0 0 0 .25rem rgba(0,86,179,.15);
    border-color:var(--color-secundario);
}

.aviso-datos{
    background:#f8f9fa;
    border-left:5px solid var(--color-principal);
    border-radius:12px;
    padding:15px;
    font-size:.90rem;
    color:#555;
}

.form-check-label{
    font-size:.90rem;
}

.btn-registrar{
    background:linear-gradient(
        135deg,
        var(--color-navidad),
        #e53935
    );
    border:none;
    border-radius:12px;
    padding:12px;
    font-weight:600;
    color:white;
    transition:.3s;
}

.btn-registrar:hover{
    transform:translateY(-2px);
    background:linear-gradient(
        135deg,
        #b80f25,
        #d62839
    );
}

.footer-text{
    text-align:center;
    font-size:.80rem;
    color:#888;
    margin-top:15px;
}

@media(max-width:576px){

    .header-navidad{
        padding:25px 15px;
    }

    .titulo{
        font-size:1.3rem;
    }

    .logo-icon{
        font-size:45px;
    }

}

</style>

</head>
<body>

<div class="card card-registro">

    <div class="header-navidad">
        <div class="logo-icon">
            <i class="bi bi-gift-fill"></i>
        </div>

        <div class="titulo text-uppercase">
          Reglas que salvan vidas
        </div>

        
    </div>

    <div class="card-body p-4">

        <div class="aviso-datos mb-4">
            <strong>Autorización de Uso de Datos Personales</strong><br>
            Al ingresar tu información autorizas a la empresa a utilizar los datos proporcionados únicamente para fines relacionados con la gestión del evento, validación de participación, contacto y comunicación institucional, manteniendo la confidencialidad y protección de la información conforme a las políticas internas vigentes.
        </div>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">
                    Número de Cédula
                </label>

                <input
                    type="text"
                    id ="ci_colaborador"
                    class="form-control"
                    name="cedula"
                    maxlength="10"
                    placeholder="Ejemplo: 1712345678"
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

          <button  class="btn btn-registrar w-100" id="btn_validate">
                <i class="bi bi-check-circle-fill"></i>
                Registrar Participación
            </button>

        <div class="footer-text">
            ¡Felices Fiestas! 🎄✨
        </div>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@4.1.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="../js/home.fn.js"></script>

</body>
</html>