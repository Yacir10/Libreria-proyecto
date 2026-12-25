<?php
require_once "DBConexion.php";

// Soporta tanto $Conexion como $conexion o $conn según lo que tenga tu DBConexion.php
if (!isset($Conexion)) {
    if (isset($conexion)) {
        $Conexion = $conexion;
    } elseif (isset($conn)) {
        $Conexion = $conn;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre    = trim($_POST["nombre"] ?? "");
    $apellidos = trim($_POST["apellidos"] ?? "");
    $correo    = trim($_POST["correo"] ?? "");
    $telefono  = trim($_POST["telefono"] ?? "");
    $asunto    = trim($_POST["asunto"] ?? "");
    $libro     = trim($_POST["libro"] ?? "");
    $mensaje   = trim($_POST["mensaje"] ?? "");

    if ($nombre === "" || $apellidos === "" || $correo === "" || $asunto === "" || $mensaje === "") {
        header("Location: index.php?error=1#contacto");
        exit();
    }

    mysqli_set_charset($Conexion, "utf8mb4");

    $sql = "INSERT INTO contactos (nombre, apellidos, correo, telefono, asunto, libro, mensaje)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($Conexion, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt,
            "sssssss",
            $nombre,
            $apellidos,
            $correo,
            $telefono,
            $asunto,
            $libro,
            $mensaje
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php?enviado=1#contacto");
            exit();
        }
        mysqli_stmt_close($stmt);
    }

    header("Location: index.php?error=1#contacto");
    exit();
}

header("Location: index.php");
exit();
?>