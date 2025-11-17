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
    
    <?php

//se arma el array POST
$nombre=$_POST['nombre'];
$email=$_POST['email'];
$comentario=$_POST["comentario"];

$destino="mail@mail.com";
$asunto="Contacto desde el sitio";
$mensaje="Nombre: ".$nombre." Email: ".$email." Mensaje: ".$comentario;

$header="From: ".$nombre."<".$email.">";

$enviado = mail($destino,$asunto,$mensaje,$header);

if($enviado == true){
	echo "Su correo ha sido enviado.";
}else{
	echo "Hubo un error en el envio del mail.";
}

include('conexion.php');



$consulta = mysqli_query($conexion, "INSERT INTO contactos (nombre,email,comentario)VALUES ( '$nombre','$email','$comentario')") or die(mysqli_error($conexion));



?>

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
