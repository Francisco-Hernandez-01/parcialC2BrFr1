<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

require_once 'conexion.php';

$msg_menu   = '';
$msg_pedido = '';
$err_menu   = '';
$err_pedido = '';

// ── Agregar plato ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_menu'])) {

    $nombre      = trim($_POST['nombre']      ?? '');
    $categoria   = trim($_POST['categoria']   ?? '');
    $precio      = trim($_POST['precio']      ?? '');
    $disponible  = $_POST['disponible']       ?? '';
    $descripcion = trim($_POST['descripcion'] ?? '') ?: null;

    $errores = [];
    if ($nombre === '')                           $errores[] = 'El nombre es obligatorio.';
    if ($categoria === '')                        $errores[] = 'Seleccione una categoría.';
    if (!is_numeric($precio) || (float)$precio <= 0) $errores[] = 'El precio debe ser mayor a 0.';
    if ($disponible === '')                       $errores[] = 'Indique disponibilidad.';

    if (empty($errores)) {
        $stmt = $pdo->prepare("INSERT INTO menu (nombre, categoria, precio, disponible, descripcion) VALUES (?,?,?,?,?)");
        $stmt->execute([$nombre, $categoria, (float)$precio, (int)$disponible, $descripcion]);
        $msg_menu = '✅ Plato agregado correctamente.';
    } else {
        $err_menu = implode('<br>', $errores);
    }
}

// ── Agregar pedido ───────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_pedido'])) {

    $id_menu        = (int)  ($_POST['id_menu']        ?? 0);
    $nombre_cliente = trim(   $_POST['nombre_cliente']  ?? '');
    $cantidad       = (int)  ($_POST['cantidad']        ?? 0);
    $tipo_pedido    = trim(   $_POST['tipo_pedido']     ?? '');
    $notas          = trim(   $_POST['notas']           ?? '') ?: null;

    $errores = [];
    if ($id_menu <= 0)          $errores[] = 'Seleccione un plato.';
    if ($nombre_cliente === '') $errores[] = 'El nombre del cliente es obligatorio.';
    if ($cantidad <= 0)         $errores[] = 'La cantidad debe ser mayor a 0.';
    if ($tipo_pedido === '')    $errores[] = 'Seleccione el tipo de pedido.';

    if (empty($errores)) {
        $stmt = $pdo->prepare("INSERT INTO pedidos (id_menu, nombre_cliente, cantidad, tipo_pedido, notas) VALUES (?,?,?,?,?)");
        $stmt->execute([$id_menu, $nombre_cliente, $cantidad, $tipo_pedido, $notas]);
        $msg_pedido = '✅ Pedido registrado correctamente.';
    } else {
        $err_pedido = implode('<br>', $errores);
    }
}

// Cargar platos para el select
$platos = $pdo->query("SELECT id, nombre FROM menu ORDER BY nombre ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Admin – El Buen Sabor</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
  <span class="brand">🍽️ El Buen Sabor</span>
  <div>
    <span class="nav-user">👤 <?= htmlspecialchars($_SESSION['usuario']) ?></span>
    <a href="index.php" class="btn btn-out">Ver tablas</a>
    <a href="login.php?logout=1" class="btn">Salir</a>
  </div>
</nav>

<div class="admin-header">
  <h1>Panel de Administración</h1>
</div>

<main class="container grid-2">

  <!-- ─── Formulario: Agregar plato ──────────────────── -->
  <section class="card">
    <h2>➕ Agregar Plato</h2>

    <?php if ($msg_menu): ?>
      <div class="alerta ok"><?= $msg_menu ?></div>
    <?php endif; ?>
    <?php if ($err_menu): ?>
      <div class="alerta error"><?= $err_menu ?></div>
    <?php endif; ?>

    <form method="POST" action="admin.php">
      <input type="hidden" name="form_menu" value="1">

      <div class="campo">
        <label>Nombre *</label>
        <input type="text" name="nombre" maxlength="100" placeholder="Nombre del plato">
      </div>

      <div class="campo">
        <label>Categoría *</label>
        <select name="categoria">
          <option value="">— Seleccione —</option>
          <option value="Desayuno">Desayuno</option>
          <option value="Plato fuerte">Plato fuerte</option>
          <option value="Bebida">Bebida</option>
          <option value="Postre">Postre</option>
        </select>
      </div>

      <div class="campo">
        <label>Precio ($) *</label>
        <input type="number" name="precio" min="0.01" step="0.01" placeholder="0.00">
      </div>

      <div class="campo">
        <label>¿Disponible? *</label>
        <div class="radio-group">
          <label><input type="radio" name="disponible" value="1"> Sí</label>
          <label><input type="radio" name="disponible" value="0"> No</label>
        </div>
      </div>

      <div class="campo">
        <label>Descripción <span class="muted">(opcional)</span></label>
        <textarea name="descripcion" rows="2" placeholder="Descripción breve..."></textarea>
      </div>

      <button type="submit" class="btn full">Guardar plato</button>
    </form>
  </section>

  <!-- ─── Formulario: Registrar pedido ───────────────── -->
  <section class="card">
    <h2>🧾 Registrar Pedido</h2>

    <?php if ($msg_pedido): ?>
      <div class="alerta ok"><?= $msg_pedido ?></div>
    <?php endif; ?>
    <?php if ($err_pedido): ?>
      <div class="alerta error"><?= $err_pedido ?></div>
    <?php endif; ?>

    <form method="POST" action="admin.php">
      <input type="hidden" name="form_pedido" value="1">

      <div class="campo">
        <label>Nombre del cliente *</label>
        <input type="text" name="nombre_cliente" maxlength="100" placeholder="Nombre completo">
      </div>

      <div class="campo">
        <label>Plato *</label>
        <select name="id_menu">
          <option value="">— Seleccione plato —</option>
          <?php foreach ($platos as $p): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="campo">
        <label>Cantidad *</label>
        <input type="number" name="cantidad" min="1" placeholder="1">
      </div>

      <div class="campo">
        <label>Tipo de pedido *</label>
        <select name="tipo_pedido">
          <option value="">— Seleccione —</option>
          <option value="Local">Local</option>
          <option value="Para llevar">Para llevar</option>
          <option value="Delivery">Delivery</option>
        </select>
      </div>

      <div class="campo">
        <label>Notas <span class="muted">(opcional)</span></label>
        <textarea name="notas" rows="2" placeholder="Alergias, preferencias..."></textarea>
      </div>

      <button type="submit" class="btn full">Registrar pedido</button>
    </form>
  </section>

</main>

<footer><p>© 2026 El Buen Sabor – Admin</p></footer>

</body>
</html>
