<?php
    /**
     * Función para traer lista de noticias
     */
    function traerListNoticias() {
        // Ver para traerme lo de listar noticias en contenido.php
    }
?>
<link href="./css/estiloshead.css" rel="stylesheet">

<header>
    <div class="carousel-container">
        <div class="carousel-slide active" style="background-image: url('./img/banner-tacna.jpg');">
            <div class="carousel-content">
                <span class="badge">ÚLTIMA HORA</span>
                <h1>Tacna avanza hacia un futuro sostenible</h1>
                <p>Nuevos proyectos buscan mejorar la calidad de vida de miles de ciudadanos tacneños.</p>
                <a href="#" class="btn-leer-mas">Leer más ➔</a>
            </div>
        </div>
        <div class="carousel-slide" style="background-image: url('./img/banner-hospital.png');">
            <div class="carousel-content">
                <span class="badge">SALUD</span>
                <h1>Hospital de Tacna incorpora equipo de última generación</h1>
                <p>Nuevo equipamiento permitirá brindar atención médica de alta calidad.</p>
                <a href="#" class="btn-leer-mas">Leer más ➔</a>
            </div>
        </div>
        <div class="carousel-slide" style="background-image: url('./img/banner-park.png');">
            <div class="carousel-content">
                <span class="badge">AMBIENTE</span>
                <h1>Parques y áreas verdes se renuevan en Tacna</h1>
                <p>Municipalidad impulsa proyecto ambiental para una ciudad más saludable.</p>
                <a href="#" class="btn-leer-mas">Leer más ➔</a>
            </div>
        </div>

        <a class="prev" onclick="changeSlide(-1)">❮</a>
        <a class="next" onclick="changeSlide(1)">❯</a>

        <div class="dots-container">
            <span class="dot active" onclick="currentSlide(0)"></span>
            <span class="dot" onclick="currentSlide(1)"></span>
            <span class="dot" onclick="currentSlide(2)"></span>
        </div>
    </div>

    <script>
        let slideIndex = 0;
        let slides = document.querySelectorAll('.carousel-slide');
        let dots = document.querySelectorAll('.dot');
        let timer;

        function showSlide(n) {
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            
            slideIndex = n;
            if (slideIndex >= slides.length) slideIndex = 0;
            if (slideIndex < 0) slideIndex = slides.length - 1;
            
            slides[slideIndex].classList.add('active');
            dots[slideIndex].classList.add('active');
        }

        function changeSlide(n) {
            clearInterval(timer);
            showSlide(slideIndex + n);
            startTimer();
        }

        function currentSlide(n) {
            clearInterval(timer);
            showSlide(n);
            startTimer();
        }

        function startTimer() {
            timer = setInterval(() => {
                showSlide(slideIndex + 1);
            }, 5000);
        }

        startTimer();
    </script>
    <div id="cuadro">
        <p>SITIO DE NOTICIAS TACNA</p>
    </div>
</header>

<nav>
    <ul>
        <li><a href="index.php">Inicio</a></li>
        <li><a href="form_agregar.php">Insertar Noticias</a></li>
        <li><a href="mante_editar.php">Editar Noticias</a></li>
        <li><a href="mante_eliminar.php">Eliminar Noticias</a></li>
        <li><a href="listar_noticias.php">Listar Noticias</a></li>
        <li><a href="form_buscar.php">Buscar</a></li>
        <li><a href="form_consultar.php">Consultas</a></li>
        <li><a href="contacto.php">Contacto</a></li>
    </ul>
</nav>