<?php
session_start();
require_once "DBConexion.php";

if (!isset($_SESSION["admin_usuario"])) {
    header("Location: login.php");
    exit();
}

$aviso = "";

// Procesar modificación de campos ocultos al cliente (estado y nota_admin)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["actualizar_registro"])) {
    $id         = intval($_POST["id"]);
    $estado     = mysqli_real_escape_string($Conexion, $_POST["estado"]);
    $nota_admin = mysqli_real_escape_string($Conexion, trim($_POST["nota_admin"]));

    $sql_update = "UPDATE contactos SET estado = '$estado', nota_admin = '$nota_admin' WHERE id = $id";
    if (mysqli_query($Conexion, $sql_update)) {
        $aviso = "<div style='background:#19d3c5; color:#1b1340; padding:0.9rem; border:3px solid #1b1340; border-radius:12px; font-weight:bold; margin-bottom:1.5rem;'>
                    ✅ Registro #$id actualizado correctamente.
                  </div>";
    }
}

// Consultar todos los registros
$consulta = mysqli_query($Conexion, "SELECT * FROM contactos ORDER BY fecha_registro DESC");

// Si se seleccionó un registro para editar
$registro_editar = null;
if (isset($_GET["editar"])) {
    $id_editar = intval($_GET["editar"]);
    $res_edit = mysqli_query($Conexion, "SELECT * FROM contactos WHERE id = $id_editar");
    if (mysqli_num_rows($res_edit) == 1) {
        $registro_editar = mysqli_fetch_assoc($res_edit);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel Administrador | LIBRERÍA LA ÚNICA</title>
  <link rel="stylesheet" href="estilos.css">
  <style>
    /* Estilos complementarios respetando tu paleta de colores */
    .tabla-admin {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border: 4px solid var(--noche);
      box-shadow: 8px 8px 0 var(--turquesa);
      margin-top: 1.5rem;
    }
    .tabla-admin th {
      background: var(--noche);
      color: var(--amarillo);
      font-family: var(--fuente-menu);
      padding: 0.9rem;
      text-align: left;
      border-bottom: 4px solid var(--magenta);
    }
    .tabla-admin td {
      padding: 0.85rem;
      border-bottom: 2px solid #e5d9f2;
      vertical-align: top;
    }
    .tabla-admin tr:hover { background: var(--papel); }
    .badge {
      display: inline-block;
      padding: 0.25rem 0.7rem;
      border-radius: 999px;
      font-family: var(--fuente-menu);
      font-weight: bold;
      font-size: 0.85rem;
      border: 2px solid var(--noche);
    }
    .badge-pendiente { background: var(--amarillo); color: var(--noche); }
    .badge-proceso   { background: var(--turquesa); color: var(--noche); }
    .badge-atendido  { background: #9ef01a; color: var(--noche); }
  </style>
</head>
<body>

  <header class="cabecera">
    <h1 class="titulo">LIBRERÍA LA ÚNICA</h1>
    <p class="lema">Bienvenido, <?php echo htmlspecialchars($_SESSION["admin_nombre"]); ?></p>
  </header>

  <!-- ===== MENÚ DEL ADMINISTRADOR ===== -->
  <nav class="menu">
    <ul class="menu-lista">
      <li><a href="admin.php">📋 Consultar Registros de Clientes</a></li>
      <li><a href="index.php" target="_blank">🌐 Ver Sitio Público</a></li>
      <li><a href="logout.php" style="color: var(--amarillo);">🚪 Cerrar Sesión</a></li>
    </ul>
  </nav>

  <main>
    <section class="seccion fondo-crema">
      <div class="contenedor">
        <h2>Gestión de Consultas y Pedidos</h2>
        <p class="intro">Consulta los mensajes enviados por los clientes y actualiza el estado interno o notas de seguimiento (campos ocultos al cliente).</p>

        <?php echo $aviso; ?>

        <!-- FORMULARIO DE EDICIÓN DE CAMPOS OCULTOS (Solo aparece al pulsar "Gestionar") -->
        <?php if ($registro_editar): ?>
          <div class="marco sombra-naranja" style="background: var(--papel); padding: 1.8rem; margin-bottom: 2.5rem;">
            <h3>Editando Registro #<?php echo $registro_editar["id"]; ?> — <?php echo htmlspecialchars($registro_editar["nombre"] . " " . $registro_editar["apellidos"]); ?></h3>
            <p><strong>Asunto:</strong> <?php echo htmlspecialchars($registro_editar["asunto"]); ?> | <strong>Libro:</strong> <?php echo htmlspecialchars($registro_editar["libro"] ?: "N/A"); ?></p>
            <p><strong>Mensaje del cliente:</strong> <em>"<?php echo htmlspecialchars($registro_editar["mensaje"]); ?>"</em></p>

            <form class="formulario" method="post" action="admin.php">
              <input type="hidden" name="id" value="<?php echo $registro_editar["id"]; ?>">

              <div class="campo">
                <label for="estado">Estado interno (No visible al cliente)</label>
                <select id="estado" name="estado">
                  <option value="Pendiente" <?php if($registro_editar["estado"]=="Pendiente") echo "selected"; ?>>Pendiente</option>
                  <option value="En proceso" <?php if($registro_editar["estado"]=="En proceso") echo "selected"; ?>>En proceso</option>
                  <option value="Atendido" <?php if($registro_editar["estado"]=="Atendido") echo "selected"; ?>>Atendido</option>
                </select>
              </div>

              <div class="campo completo">
                <label for="nota_admin">Nota privada del administrador (No visible al cliente)</label>
                <textarea id="nota_admin" name="nota_admin" rows="3" placeholder="Ej. Se llamó al cliente, libro apartado en bodega..."><?php echo htmlspecialchars($registro_editar["nota_admin"]); ?></textarea>
              </div>

              <div class="campo completo botones">
                <button type="submit" name="actualizar_registro" class="boton">Guardar Cambios</button>
                <a href="admin.php" class="boton secundario">Cancelar</a>
              </div>
            </form>
          </div>
        <?php endif; ?>

        <!-- TABLA DE CONSULTA DE REGISTROS -->
        <div style="overflow-x: auto;">
          <table class="tabla-admin">
            <thead>
              <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Contacto</th>
                <th>Asunto / Libro</th>
                <th>Mensaje</th>
                <th>Estado (Interno)</th>
                <th>Nota Admin (Interno)</th>
                <th>Acción</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($fila = mysqli_fetch_assoc($consulta)): ?>
                <?php
                  $clase_badge = "badge-pendiente";
                  if ($fila["estado"] == "En proceso") $clase_badge = "badge-proceso";
                  if ($fila["estado"] == "Atendido")   $clase_badge = "badge-atendido";
                ?>
                <tr>
                  <td><strong>#<?php echo $fila["id"]; ?></strong></td>
                  <td>
                    <?php echo htmlspecialchars($fila["nombre"] . " " . $fila["apellidos"]); ?><br>
                    <small style="color: #666;"><?php echo $fila["fecha_registro"]; ?></small>
                  </td>
                  <td>
                    <?php echo htmlspecialchars($fila["correo"]); ?><br>
                    <small><?php echo htmlspecialchars($fila["telefono"]); ?></small>
                  </td>
                  <td>
                    <strong><?php echo htmlspecialchars($fila["asunto"]); ?></strong><br>
                    <small>Libro: <?php echo htmlspecialchars($fila["libro"] ?: "Ninguno"); ?></small>
                  </td>
                  <td><?php echo htmlspecialchars($fila["mensaje"]); ?></td>
                  <td><span class="badge <?php echo $clase_badge; ?>"><?php echo htmlspecialchars($fila["estado"]); ?></span></td>
                  <td><em><?php echo htmlspecialchars($fila["nota_admin"] ?: "Sin notas"); ?></em></td>
                  <td>
                    <a href="admin.php?editar=<?php echo $fila["id"]; ?>" class="boton" style="padding: 0.4rem 0.9rem; font-size: 0.9rem;">Editar</a>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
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