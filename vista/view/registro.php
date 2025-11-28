<?php
session_start();
require_once __DIR__ . "/../config/conexion.php";

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $rol = $_POST['rol'];
    $password = $_POST['contraseña'];

    $pdo = Database::connect();

    // Verifica si el email ya existe
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $error = "El email ya está registrado.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, telefono, rol, contraseña) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$nombre, $email, $telefono, $rol, $hash])) {
            $success = "Usuario registrado con éxito. <a href='login.php'>Inicia sesión</a>";
        } else {
            $error = "Error al registrar el usuario.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro</title>
  <link rel="stylesheet" href="../css/registro.css">
</head>
<body>
  <div class="registro-container">
    <h2>¡Regístrate!</h2>

    <?php if ($error): ?>
      <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
      <p style="color:green;"><?= $success ?></p>
    <?php endif; ?>

    <form action="" method="POST">
      <label>Nombre</label>
      <input type="text" name="nombre" required>

      <label>Email</label>
      <input type="email" name="email" required>

      <label>Teléfono</label>
      <input type="text" name="telefono" required>

      <label>Rol</label>
      <select name="rol" required>
        <option value="">Seleccionar</option>
        <option value="Usuario">Usuario</option>
        <option value="Admin">Admin</option>
      </select>

      <label>Contraseña</label>
      <input type="password" name="contraseña" required>

      <button type="submit">Registrarse</button>
    </form>
  </div>
</body>
</html>