<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>INSTITUTO CASA STARK</title>

    <link rel="stylesheet" href="/PARCIAL2CLASE12/estilos.css?v=<?php echo filemtime('estilos.css'); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="icon" href="LOGOBLANCO.png">
</head>

<body>

    <header class="barra-superior">

        <a href="index.php" class="logo-instituto">
            <img src="/PARCIAL2CLASE12/LOGONEGRO.png" alt="Escudo del Instituto Casa Stark">
        </a>

        <nav class="menu-principal">
            <a href="#institucion">Institución</a>
            <a href="#carreras">Carreras</a>
            <a href="contacto.php">Contacto</a>
            <a href="cotizador.php">Cotizador</a>
        </nav>

        <a href="login.php" class="boton">ADMINISTRACION</a>

    </header>

    <div class="franja-secundaria"></div>

    <main>

        <!-- PORTADA, ESCUDO Y CARRUSEL -->

        <section class="portada-instituto">

            <div class="portada-contenido">

                <img
                    src="/PARCIAL2CLASE12/LOGOBLANCO.png"
                    alt="Escudo del Instituto Casa Stark"
                    class="portada-escudo"
                >

                <h1>INSTITUTO CASA STARK</h1>

                <p class="portada-subtitulo">
                    Formando profesionales para el futuro
                </p>

                <div class="carrusel">

                    <input type="radio" name="slide" id="slide1" checked>
                    <input type="radio" name="slide" id="slide2">
                    <input type="radio" name="slide" id="slide3">
                    <input type="radio" name="slide" id="slide4">

                    <div class="carrusel-imagenes">

                        <div class="carrusel-slide">
                            <img src="/PARCIAL2CLASE12/ambientes1.jfif" alt="Ambiente del Instituto Casa Stark">
                            <div class="texto-slide">
                                <h2>Tu futuro comienza acá</h2>
                                <p>Preparáte para nuevos desafíos y oportunidades.</p>
                            </div>
                        </div>

                        <div class="carrusel-slide">
                            <img src="/PARCIAL2CLASE12/ambientes2.jfif" alt="Espacio de estudio del instituto">
                            <div class="texto-slide">
                                <h2>Aprendé tecnología</h2>
                                <p>Estudiá carreras orientadas al mundo digital.</p>
                            </div>
                        </div>

                        <div class="carrusel-slide">
                            <img src="/PARCIAL2CLASE12/ambientes3.jfif" alt="Ambiente educativo del instituto">
                            <div class="texto-slide">
                                <h2>Construí tu camino</h2>
                                <p>Desarrollá tus habilidades y preparate para el futuro.</p>
                            </div>
                        </div>

                        <div class="carrusel-slide">
                            <img src="/PARCIAL2CLASE12/ambientes4.jfif" alt="Cuarto ambiente del instituto">
                            <div class="texto-slide">
                                <h2>Un espacio para aprender</h2>
                                <p>Conocé los ambientes del Instituto Casa Stark.</p>
                            </div>
                        </div>

                    </div>

                    <div class="carrusel-controles">
                        <label for="slide1" aria-label="Mostrar imagen 1"></label>
                        <label for="slide2" aria-label="Mostrar imagen 2"></label>
                        <label for="slide3" aria-label="Mostrar imagen 3"></label>
                        <label for="slide4" aria-label="Mostrar imagen 4"></label>
                    </div>

                </div>

            </div>

        </section>

        <!-- INFORMACIÓN INSTITUCIONAL -->

        <section class="seccion-inicio" id="institucion">

            <h2>Sobre nuestra institución</h2>

            <p>
                El Instituto Casa Stark fue fundado por Eddar Stark, quien tuvo la visión de crear una institución educativa dedicada al conocimiento, la formación y el desarrollo de las nuevas generaciones.

                Desde sus comienzos, Eddar Stark buscó construir un espacio donde los estudiantes pudieran aprender, descubrir sus capacidades y prepararse para los desafíos del futuro, especialmente en el mundo de la informática y la tecnología.

                Con el paso del tiempo, la institución fue creciendo y ampliando su propuesta educativa, incorporando nuevas carreras y espacios de formación orientados al desarrollo de software, las redes informáticas y el análisis de sistemas.

                Hoy, el Instituto Casa Stark continúa el legado de su fundador, manteniendo vivos sus valores de compromiso, responsabilidad y esfuerzo.

                Nuestra historia se construye con cada estudiante que elige aprender, crecer y superarse.
            </p>

        </section>

        <!-- CARRERAS -->

        <section class="seccion-inicio" id="carreras">

            <h2>Nuestras carreras</h2>

            <p>
                Conocé las opciones educativas que ofrece el Instituto Casa Stark.
            </p>

            <div class="tarjetas-carreras">

                <div class="tarjeta-carrera">
                    <h3>Redes y Ciberseguridad</h3>
                    <p>
                        Formación en redes informáticas, seguridad y protección
                        de sistemas.
                    </p>
                </div>

                <div class="tarjeta-carrera">
                    <h3>Desarrollo de Software</h3>
                    <p>
                        Aprendé a diseñar, desarrollar y mantener programas
                        y aplicaciones.
                    </p>
                </div>

                <div class="tarjeta-carrera">
                    <h3>Análisis de Sistemas</h3>
                    <p>
                        Estudiá el análisis de necesidades y el desarrollo
                        de soluciones informáticas.
                    </p>
                </div>

            </div>

            <a href="cotizador.php" class="boton-seccion">Consultar costos</a>

        </section>

        <!-- ACTIVIDADES -->

        <section id="actividades" class="seccion-inicio seccion-actividades">

            <h2>ACTIVIDADES DEL INSTITUTO</h2>

            <p>
                En el Instituto Casa Stark realizamos distintas actividades
                para que nuestros estudiantes puedan aprender y desarrollar
                sus conocimientos tecnológicos.
            </p>

            <div class="lista-actividades">

                <div class="actividad">
                    <strong>Talleres de programación</strong>
                    <p>Los estudiantes aprenden a crear programas, aplicaciones y páginas web.</p>
                </div>

                <div class="actividad">
                    <strong>Jornadas de ciberseguridad</strong>
                    <p>Se realizan charlas y actividades sobre seguridad informática y protección de datos.</p>
                </div>

                <div class="actividad">
                    <strong>Laboratorios de redes</strong>
                    <p>Prácticas para conectar computadoras, configurar dispositivos y crear redes.</p>
                </div>

                <div class="actividad">
                    <strong>Proyectos grupales</strong>
                    <p>Los alumnos trabajan en equipo para desarrollar soluciones tecnológicas.</p>
                </div>

                <div class="actividad">
                    <strong>Competencias tecnológicas</strong>
                    <p>Desafíos de programación, lógica y resolución de problemas informáticos.</p>
                </div>

                <div class="actividad">
                    <strong>Charlas y exposiciones</strong>
                    <p>Encuentros sobre inteligencia artificial, software y nuevas tecnologías.</p>
                </div>

                <div class="actividad">
                    <strong>Feria tecnológica</strong>
                    <p>Los estudiantes presentan sus proyectos y muestran lo aprendido durante el año.</p>
                </div>

            </div>

            <p class="cierre-actividades">
                En Casa Stark creemos que la mejor manera de aprender tecnología
                es experimentando, creando y compartiendo conocimientos.
            </p>

        </section>

        <!-- CONTACTO -->

        <section class="seccion-inicio" id="contacto">

            <h2>¿Querés saber más?</h2>

            <p>
                Si tenés dudas sobre las carreras, la inscripción o el instituto,
                podés enviarnos tu consulta desde la página de contacto.
            </p>

            <a href="contacto.php" class="boton-seccion">Contactanos</a>

        </section>

    </main>

    <footer class="pie-pagina">
        <p><strong>INSTITUTO CASA STARK</strong></p>
        <p>Formando profesionales para el futuro.</p>
        <p><?php echo date("Y"); ?> Instituto Casa Stark</p>
    </footer>

</body>
</html>