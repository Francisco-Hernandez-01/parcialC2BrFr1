<?php
// conexion.php

try {
    $pdo = new PDO('mysql:host=localhost;dbname=restaurante_buen_sabor;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE,            PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,   false);
} catch (PDOException $e) {
    die('<p style="padding:20px;color:red;">Error de conexión. Verifique que XAMPP esté corriendo y la base de datos <strong>restaurante_buen_sabor</strong> exista.</p>');
}
