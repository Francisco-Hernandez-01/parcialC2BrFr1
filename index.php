<?php
session_start();

// Si no hay sesión, ir al login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

require_once 'conexion.php';

$menu    = $pdo->query("SELECT * FROM menu ORDER BY categoria, nombre")->fetchAll();
$pedidos = $pdo->query("SELECT p.*, m.nombre AS plato FROM pedidos p JOIN menu m ON p.id_menu = m.id ORDER BY p.fecha DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>El Buen Sabor</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
  <span class="brand">🍽️ El Buen Sabor</span>
  <div>
    <span class="nav-user">👤 <?= htmlspecialchars($_SESSION['usuario']) ?></span>
    <?php if ($_SESSION['rol'] === 'admin'): ?>
      <a href="admin.php" class="btn">Panel Admin</a>
    <?php endif; ?>
    <a href="login.php?logout=1" class="btn btn-out">Salir</a>
  </div>
</nav>

<header class="hero">
  <h1>Restaurante <span>El Buen Sabor</span></h1>
  <p>Sabores auténticos de la cocina salvadoreña</p>
</header>

<main class="container">

  <section>
    <h2>📋 Menú</h2>
    <div class="tabla-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Disponible</th><th>Descripción</th></tr>
        </thead>
        <tbody>
          <?php if (empty($menu)): ?>
            <tr><td colspan="6" style="text-align:center;padding:1.5rem" class="muted">Sin registros.</td></tr>
          <?php else: ?>
            <?php foreach ($menu as $item): ?>
            <tr>
              <td><?= $item['id'] ?></td>
              <td><strong><?= htmlspecialchars($item['nombre']) ?></strong></td>
              <td><span class="badge"><?= htmlspecialchars($item['categoria']) ?></span></td>
              <td class="precio">$<?= number_format($item['precio'], 2) ?></td>
              <td><?= $item['disponible'] ? '<span class="si">✓ Sí</span>' : '<span class="no">✗ No</span>' ?></td>
              <td class="muted"><?= $item['descripcion'] ? htmlspecialchars($item['descripcion']) : '—' ?></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section>
    <h2>🧾 Pedidos recientes</h2>
    <div class="tabla-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Cliente</th><th>Plato</th><th>Cantidad</th><th>Tipo</th><th>Notas</th><th>Fecha</th></tr>
        </thead>
        <tbody>
          <?php if (empty($pedidos)): ?>
            <tr><td colspan="7" style="text-align:center;padding:1.5rem" class="muted">Sin registros.</td></tr>
          <?php else: ?>
            <?php foreach ($pedidos as $p): ?>
            <tr>
              <td><?= $p['id'] ?></td>
              <td><?= htmlspecialchars($p['nombre_cliente']) ?></td>
              <td><?= htmlspecialchars($p['plato']) ?></td>
              <td><?= $p['cantidad'] ?></td>
              <td><span class="badge"><?= htmlspecialchars($p['tipo_pedido']) ?></span></td>
              <td class="muted"><?= $p['notas'] ? htmlspecialchars($p['notas']) : '—' ?></td>
              <td><?= date('d/m/Y H:i', strtotime($p['fecha'])) ?></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

</main>

<footer><p>© 2026 Restaurante El Buen Sabor – San Miguel, El Salvador</p></footer>

</body>
</html>
