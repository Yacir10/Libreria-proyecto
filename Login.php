<?php
session_start();
require_once "DBConexion.php";

if (isset($_SESSION["admin_usuario"])) {
    header("Location: admin.php");
    exit();
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = mysqli_real_escape_string($Conexion, trim($_POST["usuario"]));
    $clave   = mysqli_real_escape_string($Conexion, trim($_POST["clave"]));

    $sql = "SELECT * FROM usuario WHERE NomUsuario = '$usuario' AND PwdUsuario = '$clave'";
    $resultado = mysqli_query($Conexion, $sql);

    if (mysqli_num_rows($resultado) == 1) {
        $fila = mysqli_fetch_assoc($resultado);
        $_SESSION["admin_usuario"] = $fila["NomUsuario"];
        $_SESSION["admin_nombre"]  = $fila["DesUsuario"];
        header("Location: admin.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Acceso Administrador | LIBRERÍA LA ÚNICA</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

  <header class="cabecera">
    <h1 class="titulo">LIBRERÍA LA ÚNICA</h1>
    <p class="lema">Portal de Administración</p>
  </header>

  <nav class="menu">
    <ul class="menu-lista">
      <li><a href="index.php">← Volver al Sitio del Cliente</a></li>
    </ul>
  </nav>

  <main>
    <section class="seccion fondo-crema">
      <div class="contenedor" style="max-width: 500px;">
        <div class="marco sombra-magenta" style="padding: 2rem; background: var(--papel);">
          <h2 style="font-size: 2rem; text-align: center;">Iniciar Sesión</h2>
          <p style="text-align: center;">Ingresa tus credenciales de administrador.</p>

          <?php if ($error != ""): ?>
            <p style="background: var(--magenta); color: #fff; padding: 0.7rem; border-radius: 8px; text-align: center; font-weight: bold;">
              <?php echo $error; ?>
            </p>
          <?php endif; ?>

          <form class="formulario" style="grid-template-columns: 1fr;" method="post" action="login.php">
            <div class="campo">
              <label for="usuario">Usuario</label>
              <input type="text" id="usuario" name="usuario" placeholder="Ej. admin" required>
            </div>

            <div class="campo">
              <label for="clave">Contraseña</label>
              <input type="password" id="clave" name="clave" placeholder="••••••••" style="width: 100%; padding: 0.7rem 0.9rem; font: inherit; border: 3px solid var(--noche); border-radius: 10px;" required>
            </div>

            <div class="campo botones" style="justify-content: center;">
              <button type="submit" class="boton">Entrar al Panel</button>
            </div>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="pie">
    <p class="pie-marca">LIBRERÍA LA ÚNICA</p>
    <p class="desarrollador">Desarrollador Yacir Medina 2026</p>
  </footer>
</body>
</html>