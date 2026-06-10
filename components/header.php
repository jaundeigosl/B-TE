<header>
    <div id="logo-container">
        <a href="<?php echo $base_path?>/"><img id="logo" src="<?php echo $base_path?>/images/sin-fondo-sin-eslogan.png" alt="Baluarte logo"></a>
        <div>
            <strong>Baluarte</strong>
            <div>
                <p>Blindaje patrimonial y financiero</p>
            </div>
        </div>
    </div>

    <div class="hamburger" id="hamburger">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </div>

    <nav id="nav-menu">
        <ul>
            <li>
                <div class="nav-btn"><a href="<?php echo $base_path?>/">Inicio</a></div>
            </li>
            <li>
                <div class="nav-btn"><a href="<?php echo $base_path?>/nosotros">Nosotros</a></div>
            </li>
            <li>
                <div class="nav-btn"><a href="<?php echo $base_path?>/servicios">Servicios</a></div>
            </li>
            <li>
                <div class="nav-btn"><a href="<?php echo $base_path;?>/contacto">Contacto</a></div>
            </li>
        </ul>
    </nav>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('nav-menu');

        if(hamburger) {
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('active');
                navMenu.classList.toggle('active');
            });
        }
    });
</script>