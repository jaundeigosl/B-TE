<?php
$base_path = BASE_PATH;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Baluarte</title>
    <link rel="icon" type="image/x-icon" href="<?php echo $base_path; ?>/images/sin-fondo.png">
    <link href="<?php echo $base_path; ?>/styles.css" rel="stylesheet">
    <link href="<?php echo $base_path; ?>/pages/contact/contact_styles.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>

    <?php require_once __DIR__ . "/../../components/header.php"; ?>

    <main>
        <section class="section bg-dark text-white text-center" style="padding: 60px 20px;">
            <div class="section-container fade-in">
                <h1 style="font-size: 2.5rem; margin-bottom: 10px;">Agenda tu asesoría</h1>
                <p style="color: #444444; max-width: 600px; margin: 0 auto;">
                    Déjanos tus datos y uno de nuestros asesores te contactará para ayudarte a construir una estrategia
                    de protección financiera a tu medida.
                </p>
            </div>
        </section>

        <section class="section">
            <div class="section-container fade-in delay-1">
                <div class="contact-wrapper">
                    <div id="message-container" class="message-container alert" style="display: none;">
                    </div>
                    <form action="#" method="POST" class="contact-form">
                        <div class="form-group">
                            <label for="nombre">Nombre completo</label>
                            <input type="text" id="nombre" name="nombre" placeholder="Ej. Juan Pérez" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="telefono">Teléfono</label>
                                <input type="tel" id="telefono" name="telefono" placeholder="Tu número de contacto"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="email">Correo electrónico</label>
                                <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="interes">Tipo de interés</label>
                            <select id="interes" name="interes" required>
                                <option value="" disabled selected>Selecciona una opción</option>
                                <option value="personal">Protección Personal</option>
                                <option value="empresarial">Protección Empresarial</option>
                                <option value="estrategia">Estrategias Financieras</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="mensaje">¿En qué podemos ayudarte?</label>
                            <textarea id="mensaje" name="mensaje" rows="4"
                                placeholder="Cuéntanos brevemente tus necesidades..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Enviar solicitud</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <a href="https://wa.me/+5214444963919" class="whatsapp-float" target="_blank" rel="noopener noreferrer">
        <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="2em" width="2em"
            xmlns="http://www.w3.org/2000/svg">
            <path
                d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232">
            </path>
        </svg>
        <span class="tooltip">Atención rápida por WhatsApp</span>
    </a>

    <?php require_once __DIR__ . "/../../components/footer.php"; ?>

    <script>
        // Mismo script de animaciones
        document.addEventListener("DOMContentLoaded", function () {
            const faders = document.querySelectorAll('.fade-in');
            const appearOptions = { threshold: 0.15 };
            const appearOnScroll = new IntersectionObserver(function (entries, observer) {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('appear');
                    observer.unobserve(entry.target);
                });
            }, appearOptions);
            faders.forEach(fader => appearOnScroll.observe(fader));
        });


        const form = document.querySelector(".contact-form");
        const messageContainer = document.getElementById("message-container");

        // 1. Capturamos el botón de envío
        const submitButton = form.querySelector('button[type="submit"]');

        form.addEventListener("submit", (e) => {
            e.preventDefault();

            // 2. Guardamos el texto original del botón
            const originalButtonText = submitButton.innerHTML;

            // 3. Deshabilitamos el botón y mostramos estado de "Carga"
            submitButton.disabled = true;
            submitButton.style.cursor = "not-allowed"; // Cambia el cursor visualmente
            submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Enviando...';

            const formData = new FormData(form);

            fetch("<?php echo $base_path; ?>/mail.php", {
                method: "POST",
                body: formData
            })
                .then(response => {
                    if (!response.ok) {
                        return response.text().then(mensajeError => {
                            if (mensajeError.includes("<!DOCTYPE html>") || mensajeError.includes("<html")) {
                                throw new Error("Error de conexión con el servidor.");
                            }
                            throw new Error(mensajeError);
                        });
                    }
                    return response.text();
                })
                .then(data => {
                    // ÉXITO
                    messageContainer.textContent = data; // o un mensaje más amigable
                    messageContainer.classList.remove("alert-error");
                    messageContainer.classList.add("alert-success");
                    messageContainer.style.display = "block";

                    form.style.display = "none"; // Ocultamos el formulario
                    // Ojo: Como ocultamos todo el formulario, no hace falta restaurar el botón aquí.
                })
                .catch(error => {
                    // ERROR
                    console.error('Error procesando el formulario:', error.message);
                    messageContainer.textContent = "Atención: " + error.message;
                    messageContainer.classList.remove("alert-success");
                    messageContainer.classList.add("alert-error");
                    messageContainer.style.display = "block";

                    // 4. RESTAURAMOS el botón para que puedan corregir y reintentar
                    submitButton.disabled = false;
                    submitButton.style.cursor = "pointer";
                    submitButton.innerHTML = originalButtonText;
                });
        });

    </script>
</body>

</html>