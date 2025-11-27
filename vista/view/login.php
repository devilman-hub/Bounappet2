<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["email"];
    $clave = $_POST["password"];

    // Aquí iría la validación contra la base de datos
    if ($usuario === "julio@gmail.com" && $clave === "12345") {
        echo "Bienvenido, $usuario";
    } else {
        echo "Credenciales incorrectas";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="../css/login.css">
</head>
<body>
  <div class="login-container">
    <h2>¡Bienvenido, Corazóne!</h2>

    <form action="" method="POST">
      <label for="email">Correo electrónico</label>
      <input type="email" id="email" name="email" required>

      <label for="password">Contraseña</label>
      <input type="password" id="password" name="password" required>

      <button type="submit">Ingresar</button>
    </form>

    <p class="registro">¿No tienes cuenta? <a href="./registro.php">¡Regístrate!</a></p>
  </div>
</body>
</html>
