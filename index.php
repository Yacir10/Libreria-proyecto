<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>LIBRERÍA LA ÚNICA | Libros para todos los lectores</title>
  <meta name="description" content="Librería La Única: novelas, libros infantiles, textos académicos, eventos de lectura y envíos a domicilio.">
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E📚%3C/text%3E%3C/svg%3E">
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

  <!-- ===== CABECERA ===== -->
  <header class="cabecera">
    <h1 class="titulo">LIBRERÍA LA ÚNICA</h1>
    <p class="lema">Cada libro encuentra a su lector</p>
  </header>

  <!-- ===== MENÚ PRINCIPAL (horizontal) ===== -->
  <nav class="menu" aria-label="Menú principal">
    <input type="checkbox" id="menu-toggle" class="menu-check" aria-label="Abrir o cerrar el menú">
    <label for="menu-toggle" class="menu-boton">☰ Menú</label>

    <ul class="menu-lista">
      <li><a href="#inicio">Inicio</a></li>
      <li class="tiene-sub">
        <a href="#catalogo">Catálogo</a>
        <ul class="submenu">
          <li><a href="#novelas">Novelas y narrativa</a></li>
          <li><a href="#infantil">Libros infantiles</a></li>
          <li><a href="#academicos">Textos académicos</a></li>
        </ul>
      </li>
      <li><a href="#eventos">Eventos</a></li>
      <li><a href="#servicios">Servicios</a></li>
      <li class="tiene-sub">
        <a href="#nosotros">Nosotros</a>
        <ul class="submenu">
          <li><a href="#historia">Nuestra historia</a></li>
          <li><a href="#mision">Misión y visión</a></li>
          <li><a href="#horario">Horario</a></li>
        </ul>
      </li>
      <li><a href="#contacto">Contacto</a></li>
      <li><a href="login.php">🔒 Admin</a></li>
    </ul>
  </nav>

  <main>

    <!-- ===== SECCIÓN 1: INICIO ===== -->
    <section id="inicio" class="seccion fondo-papel">
      <div class="contenedor inicio">
        <div class="inicio-texto">
          <h2>Una librería que no se parece a ninguna</h2>
          <p>En La Única creemos que leer no debería ser complicado ni caro. Aquí encuentras desde la novela que te va a quitar el sueño hasta el texto que necesitas para tu próximo examen, con atención de lectores para lectores.</p>
          <p>Entra, recorre los estantes y llévate algo que no sabías que estabas buscando.</p>
          <p class="botones">
            <a class="boton" href="#catalogo">Ver el catálogo</a>
            <a class="boton secundario" href="#contacto">Escríbenos</a>
          </p>
        </div>
        <figure class="marco">
          <div class="imagen img-inicio" role="img" aria-label="Estantes llenos de libros de colores bajo la luz de una lámpara"></div>
        </figure>
      </div>

      <div class="contenedor">
        <h3 class="centrado">Por qué elegirnos</h3>
        <ul class="destacados">
          <li>
            <strong>Variedad real</strong>
            <span>Más de 5,000 títulos entre ficción, no ficción, infantil y académico.</span>
          </li>
          <li>
            <strong>Precios justos</strong>
            <span>Descuentos para estudiantes y ediciones de bolsillo al alcance de todos.</span>
          </li>
          <li>
            <strong>Te asesoramos</strong>
            <span>Nuestro equipo lee lo que vende y te recomienda con honestidad.</span>
          </li>
        </ul>
      </div>
    </section>

    <!-- ===== SECCIÓN 2: CATÁLOGO (con subsecciones) ===== -->
    <section id="catalogo" class="seccion fondo-crema">
      <div class="contenedor">
        <h2>Catálogo</h2>
        <p class="intro">Organizamos nuestros libros en tres grandes áreas. Cada una tiene su propio rincón en la tienda y puede crecer con nuevas categorías.</p>

        <!-- Subsección 2.1 -->
        <article id="novelas" class="subseccion">
          <figure class="marco sombra-magenta subseccion-img">
            <div class="imagen img-novelas" role="img" aria-label="Libro abierto rodeado de corazones y estrellas"></div>
          </figure>
          <div>
            <h3>Novelas y narrativa</h3>
            <p>Historias para perderse una tarde entera. Tenemos clásicos de la literatura latinoamericana, novela contemporánea, misterio, ciencia ficción, romance y poesía.</p>
            <ul class="lista">
              <li>Clásicos como <em>Cien años de soledad</em> y <em>Don Quijote de la Mancha</em></li>
              <li>Novela negra, fantasía y ciencia ficción</li>
              <li>Poesía y antologías de cuentos</li>
              <li>Ediciones de bolsillo desde precios muy accesibles</li>
            </ul>
          </div>
        </article>

        <!-- Subsección 2.2 -->
        <article id="infantil" class="subseccion invertida">
          <figure class="marco sombra-turquesa subseccion-img">
            <div class="imagen img-infantil" role="img" aria-label="Cohete, cubos con letras y estrellas sobre un fondo turquesa"></div>
          </figure>
          <div>
            <h3>Libros infantiles</h3>
            <p>Un rincón pensado a la altura de los más pequeños. Álbumes ilustrados, cuentos para dormir, libros de actividades y primeras lecturas para que descubran el gusto por los libros desde temprano.</p>
            <ul class="lista">
              <li>Álbumes ilustrados y cuentos clásicos</li>
              <li>Libros de texturas y sonidos para bebés</li>
              <li>Primeras lecturas por niveles</li>
              <li>Cuadernos de dibujo y actividades</li>
            </ul>
          </div>
        </article>

        <!-- Subsección 2.3 -->
        <article id="academicos" class="subseccion">
          <figure class="marco sombra-naranja subseccion-img">
            <div class="imagen img-academicos" role="img" aria-label="Birrete de graduación sobre una pila de libros"></div>
          </figure>
          <div>
            <h3>Textos académicos</h3>
            <p>Todo lo que necesitas para estudiar: libros de texto de primaria, secundaria y universidad, diccionarios, atlas y material de consulta. Si tu profesor lo pidió, lo conseguimos.</p>
            <ul class="lista">
              <li>Matemáticas, ciencias, idiomas y ciencias sociales</li>
              <li>Diccionarios, gramáticas y enciclopedias</li>
              <li>Libros técnicos y de preparación para exámenes</li>
              <li>Descuento especial presentando carnet de estudiante</li>
            </ul>
          </div>
        </article>
      </div>
    </section>

    <!-- ===== SECCIÓN 3: EVENTOS ===== -->
    <section id="eventos" class="seccion fondo-papel">
      <div class="contenedor">
        <h2>Eventos</h2>
        <p class="intro">La Única también es un lugar para reunirse. Estas son las actividades que organizamos durante el año.</p>

        <article class="subseccion invertida">
          <figure class="marco sombra-magenta subseccion-img">
            <div class="imagen img-eventos" role="img" aria-label="Escenario con un atril, un libro abierto y público sentado"></div>
          </figure>
          <div>
            <h3>Club de lectura</h3>
            <p>Cada mes elegimos un libro y nos reunimos a conversar sobre él con café de por medio. No necesitas ser experto: solo ganas de compartir lo que leíste.</p>

            <h3>Presentaciones y firmas</h3>
            <p>Recibimos a autores locales y nacionales para presentar sus obras, responder preguntas y firmar ejemplares.</p>

            <h3>Cuentacuentos para niños</h3>
            <p>Los sábados por la mañana, nuestro rincón infantil se llena de voces, títeres e historias.</p>
          </div>
        </article>
      </div>
    </section>

    <!-- ===== SECCIÓN 4: SERVICIOS ===== -->
    <section id="servicios" class="seccion fondo-crema">
      <div class="contenedor">
        <h2>Servicios</h2>
        <p class="intro">Más que vender libros, queremos que conseguir el que buscas sea fácil.</p>

        <article class="subseccion">
          <figure class="marco sombra-turquesa subseccion-img">
            <div class="imagen img-servicios" role="img" aria-label="Camión de reparto con cajas de libros"></div>
          </figure>
          <div>
            <h3>Pedidos especiales</h3>
            <p>¿No encuentras un título? Lo pedimos por ti. Te avisamos en cuanto llegue a la tienda.</p>

            <h3>Envíos a domicilio</h3>
            <p>Hacemos entregas en la ciudad y envíos al interior del país. Empacamos cada libro con cuidado para que llegue en perfecto estado.</p>

            <h3>Forrado y regalos</h3>
            <p>Forramos tus libros escolares y preparamos paquetes de regalo con tarjeta incluida.</p>
          </div>
        </article>
      </div>
    </section>

    <!-- ===== SECCIÓN 5: NOSOTROS (con subsecciones) ===== -->
    <section id="nosotros" class="seccion fondo-papel">
      <div class="contenedor">
        <h2>Nosotros</h2>

        <div class="subseccion">
          <figure class="marco sombra-naranja subseccion-img">
            <div class="imagen img-nosotros" role="img" aria-label="Fachada de la librería con toldo de rayas y escaparate de libros"></div>
          </figure>
          <div>
            <div id="historia">
              <h3>Nuestra historia</h3>
              <p>La Única nació como un pequeño local con apenas tres estantes y una idea clara: que cualquier persona del barrio pudiera encontrar un buen libro sin gastar de más. Con los años, los estantes se multiplicaron y los clientes se volvieron amigos.</p>
            </div>

            <div id="mision">
              <h3>Misión y visión</h3>
              <p><strong>Misión:</strong> acercar los libros a toda la comunidad con buen servicio, precios justos y variedad.</p>
              <p><strong>Visión:</strong> ser la librería de referencia de la ciudad, un espacio donde leer sea parte de la vida diaria.</p>
            </div>

            <div id="horario">
              <h3>Horario de atención</h3>
              <ul class="lista">
                <li>Lunes a sábado: 8:00 a. m. a 7:00 p. m.</li>
                <li>Domingos: 10:00 a. m. a 3:00 p. m.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== SECCIÓN 6: CONTACTO (FORMULARIO) ===== -->
    <section id="contacto" class="seccion fondo-crema">
      <div class="contenedor">
        <h2>Contacto</h2>
        <p class="intro">Escríbenos para consultar un libro, hacer un pedido o preguntar por nuestros eventos. Te respondemos lo antes posible.</p>

        <div class="contacto-grid">

          <div>
            <?php if (isset($_GET['enviado']) && $_GET['enviado'] == '1'): ?>
              <div style="background: var(--turquesa); border: 3px solid var(--noche); border-radius: 12px; padding: 1rem; margin-bottom: 1.2rem; font-weight: bold; box-shadow: 5px 5px 0 var(--noche);">
                ¡Gracias! Tu mensaje fue enviado correctamente. Te responderemos pronto.
              </div>
            <?php elseif (isset($_GET['error'])): ?>
              <div style="background: var(--magenta); color: #fff; border: 3px solid var(--noche); border-radius: 12px; padding: 1rem; margin-bottom: 1.2rem; font-weight: bold; box-shadow: 5px 5px 0 var(--noche);">
                Ocurrió un problema al guardar tu mensaje. Inténtalo de nuevo.
              </div>
            <?php endif; ?>

            <form id="formulario-contacto" class="formulario" action="guardar_contacto.php" method="post">
              <div class="campo">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required>
              </div>

              <div class="campo">
                <label for="apellidos">Apellidos</label>
                <input type="text" id="apellidos" name="apellidos" placeholder="Tus apellidos" required>
              </div>

              <div class="campo">
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" placeholder="nombre@correo.com" required>
              </div>

              <div class="campo">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" placeholder="0000-0000">
              </div>

              <div class="campo">
                <label for="asunto">Asunto</label>
                <select id="asunto" name="asunto" required>
                  <option value="">Selecciona una opción</option>
                  <option value="Consulta sobre un libro">Consulta sobre un libro</option>
                  <option value="Pedido especial">Pedido especial</option>
                  <option value="Envío a domicilio">Envío a domicilio</option>
                  <option value="Eventos y club de lectura">Eventos y club de lectura</option>
                  <option value="Otro">Otro</option>
                </select>
              </div>

              <div class="campo">
                <label for="libro">Título o autor de interés</label>
                <input type="text" id="libro" name="libro" placeholder="Opcional">
              </div>

              <div class="campo completo">
                <label for="mensaje">Mensaje</label>
                <textarea id="mensaje" name="mensaje" rows="5" placeholder="Cuéntanos qué necesitas" required></textarea>
              </div>

              <div class="campo completo">
                <label class="casilla">
                  <input type="checkbox" id="acepto" name="acepto" required>
                  Acepto que La Única use mis datos para responder este mensaje.
                </label>
              </div>

              <div class="campo completo botones">
                <button type="submit" class="boton">Enviar mensaje</button>
                <button type="reset" class="boton secundario">Limpiar</button>
              </div>
            </form>
          </div>

          <aside class="datos" aria-label="Datos de la librería">
            <h3>Visítanos</h3>
            <p>Avenida Principal, Calle #6, local 12<br>Centro de la Ciudad de Matina</p>
            <h3>Llámanos</h3>
            <p>(506) 2297-3247</p>
            <h3>WhatsApp</h3>
            <p>(506) 6226-4710</p>
            <h3>Escríbenos</h3>
            <p>contacto@libreriaunica.com</p>
          </aside>
        </div>
      </div>
    </section>

  </main>

  <!-- ===== PIE DE PÁGINA ===== -->
  <footer class="pie">
    <p class="pie-marca">LIBRERÍA LA ÚNICA</p>
    <p class="desarrollador">Desarrollador Yacir Medina 2026</p>
  </footer>

</body>
</html>