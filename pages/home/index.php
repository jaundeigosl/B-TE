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
    <link href= "<?php echo $base_path; ?>/styles.css" rel="stylesheet">
    <link href="<?php echo $base_path; ?>/pages/home/home_styles.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" /></head>

<body>

    <?php require_once __DIR__ . "/../../components/header.php"; ?>

    <!-- #region -->

    <main>
        <!-- Hero-->
        <section id="hero">
            <div class="hero-content fade-in">
                <h1>Blindaje patrimonial y financiero para tu tranquilidad</h1>
                <p>Protegemos tu patrimonio, tu salud y tu estabilidad económica con estrategias diseñadas a tu medida.</p>
                <a href="<?php echo $base_path?>/contacto" class="btn btn-primary">Agenda tu asesoría sin costo →</a>
            </div>
            <div class="hero-image">
            </div>
        </section>

        <!-- Propuesta de valor -->
        <section class="section">
            <div class="section-container text-center">
                <h2 class="section-title fade-in">Protección real, no solo seguros</h2>
                
                <div class="features-grid">
                    <div class="feature-item fade-in delay-1">
                        <div class="icon-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                        <h3>Asesoría personalizada</h3>
                        <p>Estrategias adaptadas a tus necesidades y objetivos específicos.</p>
                    </div>
                    <div class="feature-item fade-in delay-2">
                        <div class="icon-circle">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 5c-1.5 0-2.8 1.4-3 2-3.5-1.5-11-.3-11 5 0 1.8 0 3 2 4.5V20h4v-2h3v2h4v-4c1-.5 1.7-1 2-2h2v-4h-2c0-1-.5-1.5-1-2V5z"></path><path d="M2 9v1c0 1.1.9 2 2 2h1"></path></svg>
                        </div>
                        <h3>Estrategias de ahorro</h3>
                        <p>Optimización financiera para maximizar tu patrimonio.</p>
                    </div>
                    <div class="feature-item fade-in delay-3">
                        <div class="icon-circle">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline><path d="m9 15 2 2 4-4"></path></svg>
                        </div>
                        <h3>Acompañamiento continuo</h3>
                        <p>Seguimiento constante y ajustes en tiempo real.</p>
                    </div>
                    <div class="feature-item fade-in delay-4">
                        <div class="icon-circle">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        </div>
                        <h3>Respaldo de aseguradoras</h3>
                        <p>Alianzas con las instituciones más confiables del mercado.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 🔹 Soluciones Integrales (Tarjetas con imagen) -->
        <section class="section bg-light">
            <div class="section-container">
                <h2 class="section-title fade-in text-left">Soluciones Integrales</h2>
                
                <div class="solutions-grid">
                    <div class="solution-card fade-in delay-1 top-border-green">
                        <div class="solution-image">
                            <img src="<?php echo $base_path; ?>/images/personal.webp" alt="Protección personal">
                        </div>
                        <div class="solution-content">
                            <img src="<?php echo $base_path; ?>/images/iconos/vida.png" alt="Simbolo de vida">
                            <h3>Protección personal</h3>
                            <p>Seguros de vida y ahorro para la vejez, gastos médicos, seguro de automóvil, empresarial.</p>
                            <a href="<?php echo $base_path?>/servicios#services" class="text-link">Conoce más →</a>
                        </div>
                    </div>
                    
                    <div class="solution-card fade-in delay-2 top-border-dark">
                        <div class="solution-image">
                            <img src="<?php echo $base_path; ?>/images/empresa.webp" alt="Empresarial">
                        </div>
                        <div class="solution-content">
                            <img src="<?php echo $base_path; ?>/images/iconos/empresa.png" alt="imagen de empresa">
                            <h3>Empresarial</h3>
                            <p>Soluciones integrales para proteger tu negocio, colaboradores y activos corporativos.</p>
                            <a href="<?php echo $base_path?>/servicios#services" class="text-link">Conoce más →</a>
                        </div>
                    </div>
                    
                    <div class="solution-card fade-in delay-3 top-border-green">
                        <div class="solution-image">
                            <img src="<?php echo $base_path; ?>/images/financiera.webp" alt="Estrategias financieras">
                        </div>
                        <div class="solution-content">
                            <img src="<?php echo $base_path; ?>/images/iconos/ahorro.png" alt="imagen de ahorro">
                            <h3>Estrategias financieras</h3>
                            <p>Planificación patrimonial, inversión y ahorro para construir un futuro sólido.</p>
                            <a href="<?php echo $base_path?>/servicios#services" class="text-link">Conoce más →</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--Cómo trabajamos -->
        <section class="section">
            <div class="section-container text-center">
                <h2 class="section-title fade-in">Así te ayudamos a proteger tu futuro</h2>
                
                <div class="timeline-minimal fade-in delay-1">
                    <div class="timeline-line"></div>
                    
                    <div class="timeline-step">
                        <div class="step-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
                        </div>
                        <h4>DIAGNÓSTICO</h4>
                        <p>Análisis de tu situación actual</p>
                    </div>
                    
                    <div class="timeline-step">
                        <div class="step-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path></svg>
                        </div>
                        <h4>ANÁLISIS</h4>
                        <p>Identificación de riesgos y oportunidades</p>
                    </div>
                    
                    <div class="timeline-step">
                        <div class="step-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.9 1.2 1.5 1.5 2.5"></path><path d="M9 18h6"></path><path d="M10 22h4"></path></svg>
                        </div>
                        <h4>ESTRATEGIA</h4>
                        <p>Diseño de soluciones personalizadas</p>
                    </div>
                    
                    <div class="timeline-step">
                        <div class="step-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"></path><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"></path><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"></path></svg>
                        </div>
                        <h4>IMPLEMENTACIÓN</h4>
                        <p>Ejecución del plan de protección</p>
                    </div>
                    
                    <div class="timeline-step">
                        <div class="step-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"></path><path d="m19 9-5 5-4-4-3 3"></path></svg>
                        </div>
                        <h4>SEGUIMIENTO</h4>
                        <p>Monitoreo y ajustes continuos</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Socios comerciales -->
        <section class="section bg-light">
            <div class="section-container fade-in">
                <div class="text-center">
                    <h2 class="section-title">Respaldados por aseguradoras líderes</h2>
                    <p class="section-subtitle">Trabajamos con las instituciones más confiables del mercado</p>
                </div>

                <div class="container-carrousel">
                    <div class="carousel-track" id="track">
                        <!-- Tarjetas -->
                        <div class="partner-card"><img src="<?php echo $base_path; ?>/images/ELPOTOSI-logo.jpg" alt="El Potosi"></div>
                        <div class="partner-card"><img src="<?php echo $base_path; ?>/images/mapfre-logo.png" alt="MAPFRE"></div>
                        <div class="partner-card"><img src="<?php echo $base_path; ?>/images/HDI-SEGUROS-LOGO.png" alt="HDI"></div>
                        <div class="partner-card"><img src="<?php echo $base_path; ?>/images/Seguros-BX-logo.jpg" alt="BX+"></div>
                        <div class="partner-card"><img src="<?php echo $base_path; ?>/images/QUALITAS-Seguros-logo.png" alt="QUALITAS"></div>
                        <div class="partner-card"><img src="<?php echo $base_path; ?>/images/ana-seguros-logo.png" alt="ANA"></div>
                        <div class="partner-card"><img src="<?php echo $base_path; ?>/images/Zurich-Seguros-logo.jpg" alt="ZURICH"></div>
                        <div class="partner-card"><img src="<?php echo $base_path; ?>/images/plan-seguro-logo.jpg" alt="Plan Seguro"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Final -->
        <section id="cta-minimal" class="fade-in">
            <div class="section-container text-center">
                <h2>Empieza hoy a proteger tu futuro</h2>
                <p>Agenda una consulta sin compromiso y descubre cómo podemos blindar tu patrimonio</p>
                <a href="<?php echo $base_path?>/contacto" class="btn btn-secondary btn-light">
                    Contactar a un asesor 
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left: 8px;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                </a>
            </div>
        </section>

    </main>

    <!-- Footer-->

    <?php require_once __DIR__ . "/../../components/footer.php"; ?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const faders = document.querySelectorAll('.fade-in');
            const appearOptions = { threshold: 0.15, rootMargin: "0px 0px -50px 0px" };
            const appearOnScroll = new IntersectionObserver(function(entries, observer) {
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

<script>

window.onload = function() {
    const track = document.getElementById('track');
    const cards = Array.from(track.children);
    
    cards.forEach(card => {
        const clone = card.cloneNode(true);
        track.appendChild(clone);
    });
};

</script>

</html>