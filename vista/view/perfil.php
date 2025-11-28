<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Perfil Usuario</title>
</head>
<body>
  <h2>Bienvenido, <?= htmlspecialchars($usuario['nombre']) ?></h2>
  <p>Rol: <?= htmlspecialchars($usuario['rol']) ?></p>

  <?php if ($usuario['rol'] === 'Admin'): ?>
    <p>Opciones de administrador:</p>
    <ul>
      <li><a href="registrarusuarios.php">Registrar Usuarios</a></li>
      <li>Otras opciones...</li>
    </ul>
  <?php endif; ?>

  <a href="logout.php">Cerrar sesión</a>
</body>
</html>