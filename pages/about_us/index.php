<?php 
$base_path = BASE_PATH; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros - Baluarte</title>
    <link rel="icon" type="image/x-icon" href="<?php echo $base_path;?>/images/sin-fondo.png">
    <link href="<?php echo $base_path; ?>/styles.css" rel="stylesheet">
    <link href="<?php echo $base_path; ?>/pages/about_us/about_us_styles.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" /></head>
<body>

     <?php require_once __DIR__ . "/../../components/header.php"; ?>

    <main>
        <section id="hero-interior" class="hero-image section bg-dark text-white">
            <div class="hero-container fade-in">
                <div class="hero-nosotros-content">
                    <h1 class="hero-title" style="color: white; margin-bottom: 20px;">Una nueva forma de entender la protección financiera</h1>
                    <p class="hero-subtitle lead-text">
                        Somos un grupo de asesores que, desde 2012, hemos trabajado con distintas compañías del sector asegurador, detectando la necesidad de cambiar la forma en que las personas entienden su protección financiera.
                    </p>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-container">
                <div class="concept-grid fade-in delay-1">
                    <div class="concept-text">
                        <h2>El concepto Baluarte</h2>
                        <p>Baluarte nace como un concepto de defensa y fortaleza, enfocado en proteger el patrimonio ante cualquier imprevisto económico. No solo vendemos pólizas; construimos muros de contención financiera para nuestros clientes.</p>
                    </div>
                    <div class="concept-image">
                        <img class="top-border-dark" src="<?php echo $base_path; ?>/images/abogados.webp" alt="Fortaleza y Protección">
                    </div>
                </div>
            </div>
        </section>

        <section class="section bg-light">
            <div class="section-container">
                <div class="mv-grid">
                    <div class="mv-card fade-in delay-1 top-border-green">
                        <h3>Visión</h3>
                        <p>Consolidarnos como el mejor grupo de asesores del sector asegurador, brindando confianza y tranquilidad a nuestros clientes mediante certeza financiera a corto, mediano y largo plazo.</p>                        
                        <div class="concept-image"> <img src="<?php echo $base_path?>/images/vision.webp" alt="vision financiera"> </div>
                    </div>
                    <div class="mv-card fade-in delay-2 top-border-green">                        
                        <h3>Misión</h3>
                        <p>Aportar nuestra experiencia y conocimiento para generar un cambio en la cultura de la protección patrimonial y financiera en México, involucrando a diferentes sectores de la población.</p>
                        <div class="concept-image"> <img src="<?php echo $base_path?>/images/mision.webp" alt=""> </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-container text-center">
                <h2 class="section-title fade-in">En qué creemos</h2>
                <div class="beliefs-grid">
                    <div class="belief-item fade-in delay-1">
                        <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="2.5em" width="2.5em" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.854 6.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 8.793l2.646-2.647a.5.5 0 0 1 .708 0"></path><path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2"></path><path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1z"></path></svg>
                        <p>La prevención es mejor que la reacción</p>
                    </div>
                    <div class="belief-item fade-in delay-2">
                        <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="2.5em" width="2.5em" xmlns="http://www.w3.org/2000/svg"><path d="M15.985 8.5H8.207l-5.5 5.5a8 8 0 0 0 13.277-5.5zM2 13.292A8 8 0 0 1 7.5.015v7.778zM8.5.015V7.5h7.485A8 8 0 0 0 8.5.015"></path></svg>
                        <p>La información financiera debe ser clara</p>
                    </div>
                    <div class="belief-item fade-in delay-3">
                        <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="2.5em" width="2.5em" xmlns="http://www.w3.org/2000/svg"><path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1L7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002-.014.002zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a6 6 0 0 0-1.23-.247A7 7 0 0 0 5 9c-4 0-5 3-5 4q0 1 1 1h4.216A2.24 2.24 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.5 5.5 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4"></path></svg>
                        <p>Cada cliente necesita una estrategia distinta</p>
                    </div>
                    <div class="belief-item fade-in delay-4">
                        <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="2.5em" width="2.5em" xmlns="http://www.w3.org/2000/svg"><path d="M5.5 9.511c.076.954.83 1.697 2.182 1.785V12h.6v-.709c1.4-.098 2.218-.846 2.218-1.932 0-.987-.626-1.496-1.745-1.76l-.473-.112V5.57c.6.068.982.396 1.074.85h1.052c-.076-.919-.864-1.638-2.126-1.716V4h-.6v.719c-1.195.117-2.01.836-2.01 1.853 0 .9.606 1.472 1.613 1.707l.397.098v2.034c-.615-.093-1.022-.43-1.114-.9zm2.177-2.166c-.59-.137-.91-.416-.91-.836 0-.47.345-.822.915-.925v1.76h-.005zm.692 1.193c.717.166 1.048.435 1.048.91 0 .542-.412.914-1.135.982V8.518z"></path><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"></path><path d="M8 13.5a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11m0 .5A6 6 0 1 0 8 2a6 6 0 0 0 0 12"></path></svg>
                        <p>La tranquilidad financiera sí se construye</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="cta-minimal" class="fade-in">
            <div class="section-container text-center">
                <h2>Protege tu futuro con expertos</h2>
                <p>Nuestra experiencia desde 2012 es tu mejor garantía.</p>
                <a href="<?php echo $base_path; ?>/contacto" class="btn btn-secondary btn-light">Agenda tu asesoría personalizada</a>
            </div>
        </section>
    </main>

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
</html>