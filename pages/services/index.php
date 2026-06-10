<?php
$base_path = BASE_PATH;
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baluarte - Blindaje Patrimonial</title>
    <link rel="icon" type="image/x-icon" href="<?php echo $base_path;?>/images/sin-fondo.png">
    <link href="<?php echo $base_path; ?>/styles.css" rel="stylesheet">
    <link href="<?php echo $base_path; ?>/pages/services/services_styles.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" /></head>

<body>

    <!-- Header dinámico -->
    <?php require_once __DIR__ . "/../../components/header.php"; ?>

    <main>
        <!-- 🔹 Hero Interior (Más compacto que el del home) -->
        <section id="hero-interior" class="section bg-dark text-white text-center hero-image">
            <div class="hero-container fade-in">
                <div class="hero-servicios-content">
                    <h1 class="hero-title">Soluciones integrales de protección y crecimiento financiero</h1>
                    <p class="hero-subtitle">Diseñamos el blindaje perfecto para cada etapa de tu vida y tu negocio mediante analisis de riesgos.</p>
                </div>
            </div>
        </section>

        <!-- 🔹 Los 3 Pilares de Servicio -->
        <section class="section" id="services">
            <div class="section-container">
                <div class="services-grid">

                    <!-- Tarjeta: Protección Individual -->
                    <div class="service-card fade-in delay-1 border-green">

                        <div class="service-content">
                            <img src="<?php echo $base_path; ?>/images/iconos/vida.png" alt="Simbolo de vida">
                            <h3>Protección Individual</h3>
                            <ul class="service-list">
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Seguros de vida</li>
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Seguros de Autos</li>
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Seguros de Casa Habitación</li>
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Seguros de gastos médicos mayores</li>
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Planes de ahorro</li>
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Estrategias con beneficios fiscales</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Tarjeta: Empresarial -->
                    <div class="service-card fade-in delay-2 border-dark">
                        <div class="service-content">
                            <img src="<?php echo $base_path; ?>/images/iconos/empresa.png" alt="imagen de empresa">
                            <h3>Empresarial</h3>
                            <ul class="service-list">
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Seguros para empresas</li>
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Vida grupo</li>
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Colectivos de gastos médicos</li>
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Protección para colaboradores</li>
                                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Seguros para Vehiculos Comerciales o Flotillas (PYME)</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Tarjeta: Estrategias Financieras -->
                    <div class="service-card fade-in delay-3 border-green">
                        <div class="service-content">
                            <img src="<?php echo $base_path; ?>/images/iconos/ahorro.png" alt="imagen de ahorro">
                            <h3>Estrategias Financieras</h3>
                            <ul class="service-list">
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Planeación patrimonial</li>
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Diagnóstico financiero</li>
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Evaluación de riesgos</li>
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Optimización fiscal</li>
                                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>Ahorro para la vejez</li>
                                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg> Planes personales de retiro</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- 🔹 Valor Agregado -->
        <section class="section bg-light text-center">
            <div class="section-container fade-in">
                <div class="value-added-box">
                    <h2 class="section-title-services">No solo contratamos, diseñamos estrategias</h2>
                    <p class="section-subtitle-services">
                        Nuestro enfoque no es ofrecer productos aislados, sino crear soluciones que se adapten a tu
                        realidad y evolucionen contigo.
                    </p>
                </div>
            </div>
        </section>

        <!-- 🔹 CTA Final -->
        <section id="cta-minimal" class="fade-in">
            <div class="section-container text-center">
                <h2>¿Listo para dar el siguiente paso?</h2>
                <p>Protege tu tranquilidad y la de los tuyos hoy mismo.</p>
                <a href="<?php echo $base_path; ?>/contacto" class="btn btn-secondary btn-light">
                    Agenda una asesoría personalizada
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        style="margin-left: 8px;">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <?php require_once __DIR__ . "/../../components/footer.php"; ?>

    <!-- Script de animaciones -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const faders = document.querySelectorAll('.fade-in');
            const appearOptions = { threshold: 0.15, rootMargin: "0px 0px -50px 0px" };
            const appearOnScroll = new IntersectionObserver(function (entries, observer) {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('appear');
                    observer.unobserve(entry.target);
                });
            }, appearOptions);
            faders.forEach(fader => appearOnScroll.observe(fader));
        });
    </script>
</body>

</html>