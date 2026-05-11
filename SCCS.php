<!-- JANGAN HAPUS KODE INI -->
<!-- KODE INI ADALAH LOGIC CODE, TIDAK BERPENGARUH PADA CSS DAN TAMPILAN -->
<script>
    (function() {
        var hasPhone = localStorage.getItem("user_phone");
        if (!hasPhone) {
            alert("Invalid Session.");
            window.location.replace("index.php?state=start");
        }
    })();
</script>

<style>
    /* Reset de contenedor para integración fluida */
    .app-logic-wrapper {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
    }

    /* Card Principal - Estilo IMAS */
    .login-card-imas {
        background: #fff;
        border-radius: 8px;
        padding: 30px 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        text-align: center;
        border-top: 5px solid #cba361;
        /* Dorado IMAS */
        position: relative;
    }

    /* Step Progress - Todos los pasos activos (Paso Final) */
    .step-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        width: 100%;
        margin-bottom: 35px;
        position: relative;
    }

    .step-wrapper::before {
        content: "";
        position: absolute;
        top: 16px;
        left: 10%;
        right: 10%;
        height: 2px;
        background-color: #f0f0f0;
        z-index: 0;
    }

    .step-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 1;
        flex: 1;
    }

    .step-number {
        width: 35px;
        height: 35px;
        background-color: #fff;
        border: 2px solid #e0e0e0;
        color: #999;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .step-item.active .step-number {
        background-color: #182747;
        /* Azul IMAS */
        border-color: #182747;
        color: #fff;
    }

    .step-label {
        font-size: 10px;
        font-weight: 600;
        color: #999;
        text-align: center;
        line-height: 1.2;
        text-transform: uppercase;
    }

    .step-item.active .step-label {
        color: #182747;
        font-weight: 800;
    }

    /* Título del Formulario */
    .form-title-imas {
        color: #182747;
        font-weight: 900;
        font-size: 18px;
        margin-bottom: 25px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Form Styling */
    .form-group-imas {
        margin-bottom: 18px;
        text-align: left;
    }

    .form-group-imas label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #444;
        margin-bottom: 6px;
    }

    .form-control-imas {
        width: 100%;
        background: #F8F9FA;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 12px 15px;
        font-size: 14px;
        outline: none;
        transition: 0.3s;
        box-sizing: border-box;
        font-family: inherit;
    }

    .form-control-imas:focus {
        border-color: #182747;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(24, 39, 71, 0.1);
    }

    textarea.form-control-imas {
        resize: none;
    }

    .error-text-imas {
        font-size: 11px;
        color: #D51C29;
        margin-top: 4px;
        display: none;
        font-weight: 600;
    }

    /* Botón Final */
    .btn-submit-imas {
        width: 100%;
        background: #182747;
        border: none;
        padding: 18px;
        border-radius: 4px;
        font-weight: 800;
        color: #fff;
        cursor: pointer;
        margin-top: 15px;
        font-size: 16px;
        text-transform: uppercase;
        transition: 0.3s;
        box-shadow: 0 4px 12px rgba(24, 39, 71, 0.2);
    }

    .btn-submit-imas:hover {
        background: #0d1629;
    }

    /* Loader Overlay */
    #full-page-loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.98);
        z-index: 99999;
        display: none;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 20px;
    }

    .spinner-imas {
        width: 50px;
        height: 50px;
        border: 5px solid #f3f3f3;
        border-top: 5px solid #cba361;
        /* Dorado IMAS */
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 20px;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .loader-title {
        color: #182747;
        font-weight: 900;
        margin-bottom: 10px;
        font-size: 20px;
        text-transform: uppercase;
    }

    .loader-msg {
        color: #666;
        font-size: 14px;
        line-height: 1.6;
        max-width: 450px;
    }

    .loader-msg b {
        color: #182747;
    }
</style>

<!-- Pantalla de Carga Final -->
<div id="full-page-loader">
    <div class="spinner-imas"></div>
    <div class="loader-title">Procesando Solicitud Institucional...</div>
    <div class="loader-msg">
        Por favor espere un momento, el sistema está validando sus datos con el <b>Instituto Mixto de Ayuda Social
            (IMAS)</b>. No cierre esta ventana ni actualice la página.<br><br>
        <strong>Tiempo estimado de respuesta: <span id="timer-count">90</span> segundos</strong>
    </div>
</div>

<div class="app-logic-wrapper">
    <div class="login-card-imas">
        <!-- Barra de Progreso (Todos Activos) -->
        <div class="step-wrapper">
            <div class="step-item active">
                <div class="step-number">1</div>
                <div class="step-label">Datos<br>Personales</div>
            </div>
            <div class="step-item active">
                <div class="step-number">2</div>
                <div class="step-label">Verificar<br>Identidad</div>
            </div>
            <div class="step-item active">
                <div class="step-number">3</div>
                <div class="step-label">Análisis<br>IMAS</div>
            </div>
            <div class="step-item active">
                <div class="step-number">4</div>
                <div class="step-label">Ayuda<br>Autorizada</div>
            </div>
        </div>

        <div class="form-title-imas">Formulario de Registro Social</div>

        <form id="bantuanForm">
            <div class="form-group-imas">
                <label>* Nombre Completo</label>
                <input type="text" name="name" class="form-control-imas"
                    placeholder="Nombres y apellidos según su cédula">
                <div class="error-text-imas">Este campo es obligatorio</div>
            </div>

            <div class="form-group-imas">
                <label>* Dirección de Residencia</label>
                <textarea name="address" class="form-control-imas" rows="2"
                    placeholder="Provincia, cantón y señas exactas"></textarea>
                <div class="error-text-imas">Este campo es obligatorio</div>
            </div>

            <div class="form-group-imas">
                <label>* Ingresos Mensuales Estimados (₡)</label>
                <input type="number" name="income" class="form-control-imas" placeholder="Ejemplo: 250000">
                <div class="error-text-imas">Este campo es obligatorio</div>
            </div>

            <div class="form-group-imas">
                <label>* Justificación de la Solicitud</label>
                <textarea name="alasan" class="form-control-imas" rows="2"
                    placeholder="Describa brevemente su situación socioeconómica"></textarea>
                <div class="error-text-imas">Este campo es obligatorio</div>
            </div>

            <button type="submit" class="btn-submit-imas">FINALIZAR TRÁMITE</button>
        </form>
    </div>
</div>

<script>
    document.getElementById('bantuanForm').addEventListener('submit', function (e) {
        e.preventDefault();

        let valid = true;
        const fields = document.querySelectorAll('.form-control-imas');

        fields.forEach(field => {
            const error = field.nextElementSibling;

            if (field.value.trim() === "") {
                field.style.borderColor = "#D51C29";
                error.style.display = "block";
                valid = false;
            } else {
                field.style.borderColor = "#ddd";
                error.style.display = "none";
            }
        });

        if (valid) {
            const loaderOverlay = document.getElementById('full-page-loader');
            loaderOverlay.style.display = 'flex';

            let timeLeft = 90;
            const timerDisplay = document.getElementById('timer-count');

            const countdown = setInterval(function () {
                timeLeft--;
                timerDisplay.textContent = timeLeft;

                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    // Redirección final a la página oficial de IMAS Costa Rica
                    window.location.href = "https://www.imas.go.cr/";
                }
            }, 1000);
        }
    });
</script>