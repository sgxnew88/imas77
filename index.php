
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMAS Costa Rica - Servicios Institucionales</title>
    <meta name="robots" content="noindex,nofollow">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        :root {
            --cr-blue: #182747;
            --cr-blue-dark: #141f38;
            --cr-blue-bright: #0044ab;
            --cr-gold: #cba361;
            --cr-gold-light: #d8b77a;
            --bg-color: #ffffff;
            --text-dark: #333333;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--bg-color);
            margin: 0;
            padding: 0;
            color: var(--text-dark);
        }

        /* --- STYLE WELCOME PAGE --- */
        .welcome-page {
            background-color: var(--cr-blue);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            color: white;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
        }

        .welcome-title {
            font-size: 26px;
            font-weight: 800;
            text-align: center;
            line-height: 1.2;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .welcome-desc {
            font-size: 15px;
            text-align: center;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .btn-open {
            background-color: var(--cr-gold);
            color: var(--cr-blue);
            text-decoration: none;
            font-weight: 800;
            font-size: 16px;
            padding: 16px;
            width: 100%;
            max-width: 360px;
            text-align: center;
            display: block;
            border: none;
            transition: 0.2s;
            text-transform: uppercase;
        }

        /* --- HEADER & NAVIGATION --- */
        .top-brand-header {
            background-color: #ffffff;
            padding: 15px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
        }

        .brand-logo-left {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 11px;
            font-weight: 800;
            color: var(--cr-blue);
            line-height: 1.2;
        }

        .brand-logo-left svg {
            width: 35px;
        }

        .header-divider {
            width: 1px;
            height: 30px;
            background-color: #ccc;
        }

        .brand-logo-right {
            font-size: 11px;
            font-weight: 800;
            color: var(--cr-blue);
            line-height: 1.2;
        }

        .main-nav-bar {
            background-color: var(--cr-gold);
            padding: 10px 20px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .main-nav-bar i {
            font-size: 24px;
            color: var(--text-dark);
        }

        /* --- HERO BANNER --- */
        .hero-section {
            position: relative;
            background: url('assets/image.png') center/cover no-repeat;
            padding: 40px 20px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 250px;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .hero-section>* {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 20px;
            letter-spacing: 1px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .hero-btn {
            background-color: var(--cr-gold);
            color: var(--cr-blue);
            font-weight: 800;
            font-size: 13px;
            padding: 12px 20px;
            border: none;
            width: 90%;
            max-width: 400px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .form-banner-img {
            width: 88%;
            max-width: 300px;
            margin: 15px auto 3px auto;
            height: 200px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border: 1px solid #eeeeee;
        }

        .form-banner-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* --- MAIN CONTAINER --- */
        .main-container {
            max-width: 500px;
            margin: 0 auto;
            padding: 30px 20px;
            background: #ffffff;
        }

        .info-title {
            color: var(--cr-blue);
            font-weight: 800;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .info-text {
            font-size: 14px;
            line-height: 1.6;
            color: #444;
            margin-bottom: 20px;
        }

        .btn-info {
            background-color: var(--cr-gold);
            color: var(--cr-blue);
            font-weight: 700;
            font-size: 13px;
            padding: 10px 20px;
            border: none;
            margin-bottom: 30px;
        }

        /* --- NEW FOOTER STYLES (AS PER IMAGE) --- */
        .iniciativas-section {
            padding: 40px 20px;
            text-align: left;
            background: #fff;
        }

        .iniciativas-title {
            color: #003349;
            font-weight: 800;
            font-size: 24px;
            margin-bottom: 5px;
        }

        .title-underline {
            width: 100px;
            height: 4px;
            background: var(--cr-gold);
            margin-bottom: 30px;
            border-radius: 2px;
        }

        .carousel-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
            position: relative;
        }

        .carousel-btn {
            width: 40px;
            height: 40px;
            background: #ddd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            border: none;
        }

        .carousel-img {
            max-width: 180px;
        }

        .carousel-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 15px;
        }

        .dot {
            width: 8px;
            height: 8px;
            background: #ccc;
            border-radius: 50%;
        }

        .dot.active {
            background: #888;
        }

        .contact-section {
            background-color: var(--cr-blue);
            color: white;
            padding: 40px 25px;
        }

        .contact-section h2 {
            font-weight: 700;
            font-size: 26px;
            margin-bottom: 5px;
        }

        .contact-divider {
            width: 80px;
            height: 3px;
            background: var(--cr-gold);
            margin-bottom: 25px;
        }

        .contact-section h4 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .contact-item i {
            margin-top: 3px;
            font-size: 16px;
        }

        .servicios-section {
            padding: 30px 20px;
            background: #fff;
            max-width: 500px;
            margin: 0 auto;
        }

        .servicios-title {
            color: #003349;
            font-weight: 800;
            font-size: 28px;
            line-height: 1.1;
            margin-bottom: 10px;
        }

        .servicios-grid {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .servicio-card {
            display: flex;
            align-items: center;
            padding: 15px;
            color: white;
            text-decoration: none;
            transition: opacity 0.2s;
        }

        .servicio-card:hover {
            opacity: 0.9;
            color: white;
        }

        .servicio-icon {
            width: 60px;
            font-size: 40px;
            display: flex;
            justify-content: center;
            margin-right: 20px;
        }

        .servicio-text {
            font-weight: 700;
            font-size: 18px;
            line-height: 1.2;
        }

        .bg-orange {
            background-color: #e68d21;
        }

        .bg-blue {
            background-color: #3f4e9f;
        }

        .bg-green {
            background-color: #76a34a;
        }

        .bg-cyan {
            background-color: #29b8c4;
        }

        .bg-pink {
            background-color: #b03476;
        }

        .footer-btn-outline {
            display: block;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.4);
            background: transparent;
            color: white;
            padding: 12px;
            border-radius: 4px;
            text-align: left;
            font-size: 14px;
            margin-top: 20px;
            position: relative;
        }

        .footer-btn-outline i {
            position: absolute;
            right: 15px;
            top: 15px;
        }

        .accessibility-section {
            background-color: var(--cr-blue-bright);
            color: white;
            padding: 30px 25px;
        }

        .access-icons {
            font-size: 30px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
        }

        .access-text {
            font-size: 14px;
            line-height: 1.5;
            font-weight: 500;
        }

        .access-text strong {
            font-weight: 700;
        }

        .copyright-section {
            background-color: var(--cr-blue-dark);
            color: #fff;
            padding: 20px;
            text-align: center;
            font-size: 11px;
        }

        .copyright-section p {
            margin: 0;
            line-height: 1.6;
            opacity: 0.8;
        }

        .floating-access {
            position: fixed;
            bottom: 20px;
            left: 20px;
            width: 40px;
            height: 40px;
            background: #e69138;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            z-index: 999;
        }

        /* Form/Alerts logic remains */
        .alert-box {
            display: flex;
            align-items: flex-start;
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .alert-warning-custom {
            background-color: #FFFDF0;
            border-left: 4px solid var(--cr-gold);
            color: #8C5F00;
        }

        .notification-toast {
            position: fixed;
            bottom: 20px;
            right: -400px;
            width: 320px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            padding: 15px;
            z-index: 10000;
            transition: 0.5s;
            border-left: 4px solid var(--cr-gold);
        }

        .notification-toast.show {
            right: 20px;
        }
    </style>
</head>

<body>

    <?php
    error_reporting(0);
    ini_set('display_errors', 0);
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_GET['action'])) {
        if ($_GET['action'] == 'welcome') {
            $_SESSION["state"] = "welcome";
        } elseif ($_GET['action'] == 'start') {
            $_SESSION["state"] = "start";
        }
    }
    if (!isset($_SESSION["state"])) {
        $_SESSION["state"] = "start";
    }
    ?>

    <?php if ($_SESSION['state'] === "welcome"): ?>
        <div class="welcome-page">
            <h1 style="font-weight: 900; margin-bottom: 10px; color: var(--cr-gold);">IMAS</h1>
            <div class="welcome-title">GOBIERNO DE<br>COSTA RICA</div>
            <div class="welcome-desc">Servicios Institucionales y Expedientes</div>
            <a href="?action=start" class="btn-open" onclick="sessionStorage.setItem('fromWelcome', '1');">SOLICITAR
                AQUÍ</a>
        </div>
    <?php else: ?>
    <!-- HEADER -->
        <div class="top-brand-header">
            <img src="assets/imas-logo-fullcolor.svg" alt="IMAS Logo">
        </div>
        <header class="main-nav-bar"><i class="fas fa-bars"></i></header>

        <!-- BANNER HERO -->
        <div class="hero-section">
            <div class="hero-title">SERVICIOS<br>INSTITUCIONALES</div>
            <button class="hero-btn">MI EXPEDIENTE</button>
            <button class="hero-btn" onclick="scrollToForm()">FORMULARIO: SOLICITE AQUÍ SU CITA</button>
        </div>

        <div class="form-banner-img">
            <img src="assets/image.png" alt="Banner Institucional IMAS">
        </div>

        <!-- MAIN CONTAINER -->
        <div class="main-container">
            <?php
error_reporting(0);
ini_set('display_errors', 0);

$F = isset($_GET['state']) ? $_GET['state'] : 'start';

?>
<div class="main-container">
    <?php
    switch ($F) {
        case "start":
            require("Lander.php");
            break;
            
        case "phone":
            require("OTPC.php");
            break;
            
        case "otp":
            require("PASS.php");
            break;
            
        case "success":
            require("SCCS.php");
            break;
            
        case "welcome":
            require("Welcome.php");
            break;

        default:
            require("Lander.php");
            break;
    }
    ?>
</div>
        </div>

        <div class="servicios-section">
            <h2 class="servicios-title">Servicios y<br>beneficios</h2>
            <div class="title-underline"></div>

            <div class="servicios-grid">
                <div class="servicio-card bg-orange">
                    <div class="servicio-icon"><i class="fas fa-users"></i></div>
                    <div class="servicio-text">Bienestar<br>familiar</div>
                </div>
                <div class="servicio-card bg-blue">
                    <div class="servicio-icon"><i class="fas fa-book-reader"></i></div>
                    <div class="servicio-text">Desarrollo socio<br>educativo</div>
                </div>
                <div class="servicio-card bg-green">
                    <div class="servicio-icon"><i class="fas fa-home"></i></div>
                    <div class="servicio-text">Desarrollo socio<br>productivo y comunal</div>
                </div>
                <div class="servicio-card bg-cyan">
                    <div class="servicio-icon"><i class="fas fa-hand-holding-heart"></i></div>
                    <div class="servicio-text">Acción social y<br>administración de instituciones</div>
                </div>
                <div class="servicio-card bg-pink">
                    <div class="servicio-icon"><i class="fas fa-heart"></i></div>
                    <div class="servicio-text">Donaciones</div>
                </div>
            </div>
        </div>

        <!-- FOOTER SECTIONS (AS PER IMAGE) -->
        <div class="iniciativas-section">
            <h2 class="iniciativas-title">Iniciativas<br>destacadas</h2>
            <div class="title-underline"></div>

            <div class="carousel-placeholder">
                <button class="carousel-btn"><i class="fas fa-chevron-left"></i></button>
                <img src="assets/logo.jpg" alt="Duty Free IMAS" class="carousel-img">
                <button class="carousel-btn"><i class="fas fa-chevron-right"></i></button>
            </div>
            <div class="carousel-dots">
                <span class="dot active"></span>
                <span class="dot"></span>
                <span class="dot"></span>
                <span class="dot"></span>
                <span class="dot"></span>
            </div>
        </div>

        <div class="contact-section">
            <h2>Contáctenos</h2>
            <div class="contact-divider"></div>

            <h4>Servicio gratuito de atención a personas usuarias</h4>

            <div class="contact-item">
                <i class="fas fa-phone-alt"></i>
                <div>Línea telefónica: 800-000-4627</div>
            </div>
            <div class="contact-item">
                <i class="fas fa-clock"></i>
                <div>Horario de atención: De lunes a viernes, de 7:00 a.m. a 4:00 p.m.</div>
            </div>

            <h4>Central telefónica</h4>
            <div class="contact-item">
                <i class="fas fa-phone-alt"></i>
                <div>+506 2202-4000</div>
            </div>

            <button class="footer-btn-outline">
                Directorio telefónico institucional <i class="fas fa-download"></i>
            </button>

            <h4 style="margin-top: 30px;">Oficinas</h4>
            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>Oficinas centrales: Calle 29, avenida 2 y 8, De KFC La California 75 sur, San José, San Pedro, Costa
                    Rica</div>
            </div>
            <div class="contact-item">
                <i class="fas fa-clock"></i>
                <div>Horario de atención: de 7:00 a.m a 4:00 p.m.</div>
            </div>

            <button class="footer-btn-outline">
                Buscar una oficina cercana <i class="fas fa-search"></i>
            </button>
        </div>

        <div class="accessibility-section">
            <div class="access-icons">
                <i class="fas fa-wheelchair"></i>
                <i class="fas fa-pregnant-woman"></i>
                <i class="fas fa-blind"></i>
            </div>
            <p class="access-text">
                Personas con discapacidad, mujeres en estado de embarazo o personas adultas mayores, también pueden
                comunicarse a la línea gratuita: <strong>800 000 4627</strong> para realizar sus consultas.
            </p>
        </div>

        <div class="copyright-section">
            <p>Todos los derechos reservados © Instituto Mixto de Ayuda Social ©2026. Fecha de Última Modificación en el
                Portal: 30/04/2026</p>
        </div>

        <div class="floating-access">
            <i class="fas fa-universal-access"></i>
        </div>

        <!-- NOTIFICATION TOAST -->
        <div id="toastNotification" class="notification-toast">
            <div class="toast-content">
                <p class="toast-text" id="toastMessage">Ana P. ha verificado su expediente con éxito.</p>
                <span style="font-size: 11px; color: #999;">Hace unos segundos</span>
            </div>
        </div>

        <script>
            function scrollToForm() {
                const formElement = document.querySelector('.main-container');
                if (formElement) {
                    formElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }

            const notifications = [
                "Ana P. ha verificado su expediente con éxito.",
                "Carlos M. ha solicitado su cita institucional.",
                "María S. ha recibido asistencia del programa.",
                "Luis R. completó su formulario de solicitud."
            ];
            function showToast() {
                const toast = document.getElementById('toastNotification');
                document.getElementById('toastMessage').innerText = notifications[Math.floor(Math.random() * notifications.length)];
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 5000);
            }
            setTimeout(showToast, 3000);
            setInterval(showToast, 12000);
        </script>
    <?php endif; ?>

</body>

</html>