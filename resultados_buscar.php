<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="style.css" />
    <title>Sitio Pop art</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Oswald:wght@400;700&display=swap"
      rel="stylesheet"
    />
  </head>

  <body>
    <header class="header">
      <a href="index.html">
        <img src="assets/images/icono12.png" alt="pop art" class="logo-img" />
      </a>
      <nav>
        <ul>
          <li><a href="contacto.html">contacto</a></li>
          <li><a href="galeria.html">galeria</a></li>
          <li><a href="sobrenosotros.html">sobre nosotros</a></li>
          <li><a href="historiapopart.html">historia</a></li>
          <li><a href="exposiciones.html">exposiciones</a></li>
        </ul>
      </nav>
    </header>
    <section class="buscador">
      <form action="resultados_buscar.php" method="post">
        <label for="buscar"></label>
        <input
          type="search"
          id="buscar"
          name="buscar"
          placeholder="Buscar..."
        />
        <input type="submit" value="Buscar" />
      </form>
    </section>
    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-copy">
          <h1>DESCUBRÍ EL POP ART</h1>
          <p>
            Explorá el movimiento que convirtió la cultura popular en arte.
            Colores vibrantes, repetición e iconicidad.
          </p>
          <div class="hero-cta">
            <a class="btn" href="galeria.html">Ver obras</a>
            <a class="btn" href="historiapopart.html">Ver historia</a>
          </div>
        </div>
        <div class="hero-media">
          <!-- Cambiá la imagen por tu banner horizontal -->
          <img src="assets/images/marilyn-1140x1135.jpg" alt="Banner Pop Art" />
        </div>
      </div>
    </section>

    <!-- TRES BLOQUES (Qué es / Artistas / Exposiciones) -->
    <section class="section section--dots">
      <div class="container">
        <?php
	include('conexion.php');

	$buscar = $_POST['buscar'];
	echo "Su consulta: <em>".$buscar."</em><br>";

	$consulta = mysqli_query($conexion, "SELECT * FROM artistas WHERE nombre LIKE '%$buscar%' ");
?>
<article style="width:60%;margin:0 auto;border:solid;padding:10px">
	<p>Cantidad de Resultados: 
	<?php
		$nros=mysqli_num_rows($consulta);
		echo $nros;
	?>
	</p>
    
	<?php
		while($resultados=mysqli_fetch_array($consulta)) {
	?>
    <p>
    <?php	
			echo "<h2>".$resultados ['nombre'] ."</h2>". "<br>";
			echo $resultados['bio'] ;
	?>
    </p>
    <hr/>
    <?php
		}

		mysqli_free_result($consulta);
		mysqli_close($conexion);

	?>
      </div>
    </section>

    <!-- FOOTER -->
    <footer class="site-footer">
      <div class="container">
        <p>© 2025 — Sitio web sobre el Pop Art. Trabajo de cursada.</p>
        <nav class="footer-nav">
          <a href="historiapopart.html">Historia</a> ·
          <a href="galeria.html">Galería</a> ·
          <a href="exposiciones.html">Exposiciones</a> ·
          <a href="sobrenosotros.html">Sobre nosotros</a> ·
          <a href="contacto.html">Contacto</a>
        </nav>
      </div>
    </footer>
  </body>
</html>
