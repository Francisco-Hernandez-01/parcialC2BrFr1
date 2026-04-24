<?php
session_start();

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Si ya tiene sesión, redirigir según rol
if (isset($_SESSION['usuario'])) {
    header('Location: ' . ($_SESSION['rol'] === 'admin' ? 'admin.php' : 'index.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';

    if (empty($u) || empty($p)) {
        $error = 'Complete todos los campos.';
    } elseif ($u === 'admin' && $p === 'admin123') {
        $_SESSION['usuario'] = 'admin';
        $_SESSION['rol']     = 'admin';
        header('Location: admin.php');
        exit;
    } elseif ($u === 'usuario' && $p === 'usuario123') {
        $_SESSION['usuario'] = 'usuario';
        $_SESSION['rol']     = 'viewer';
        header('Location: index.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login – El Buen Sabor</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-bg">

  <div class="login-box">
    <div style="text-align:center;margin-bottom:1.5rem">
      <div style="font-size:2.5rem">🍽️</div>
      <h1>El Buen Sabor</h1>
      <p class="muted">Iniciar sesión</p>
    </div>

    <?php if ($error): ?>
      <div class="alerta error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="campo">
        <label>Usuario</label>
        <input type="text" name="username" placeholder="Usuario" autofocus
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      </div>
      <div class="campo">
        <label>Contraseña</label>
        <input type="password" name="password" placeholder="Contraseña">
      </div>
      <button type="submit" class="btn full">Ingresar</button>
    </form>
  </div>

</body>
</html>
