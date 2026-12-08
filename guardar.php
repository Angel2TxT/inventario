<?php

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';
require_once __DIR__ . '/src/logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Obtener los datos del formulario
$nombre = $_POST['nombre'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';

// Comprobar que los datos tengan el tipo esperado
if (!is_string($nombre) || !is_string($cantidad)) {
    registrarLog('ERROR', 'Datos recibidos con formato inválido al registrar producto');
    header('Location: index.php?estado=incompleto');
    exit;
}

// Eliminar espacios innecesarios
$nombre = trim($nombre);
$cantidad = trim($cantidad);

// Verificar campos vacíos
if ($nombre === '' || $cantidad === '') {
    registrarLog('ERROR', 'Intento de registro con campos vacíos');
    header('Location: index.php?estado=incompleto');
    exit;
}

// Validar el nombre del producto
if (!validarNombreProducto($nombre)) {
    registrarLog('ERROR', "Nombre de producto inválido: $nombre");
    header('Location: index.php?estado=nombre_invalido');
    exit;
}

// Validar la cantidad
if (!validarCantidadProducto($cantidad)) {
    registrarLog('ERROR', "Cantidad inválida para $nombre: $cantidad");
    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

// Guardar en la base de datos
try {
    $sentencia = $conexion->prepare(
        'INSERT INTO productos (nombre, cantidad)
         VALUES (:nombre, :cantidad)'
    );

    $sentencia->execute([
        'nombre' => $nombre,
        'cantidad' => (int) $cantidad
    ]);

    registrarLog('INFO', "Producto registrado correctamente: $nombre (cantidad: $cantidad)");
} catch (PDOException $error) {
    registrarLog('ERROR', 'No fue posible guardar el producto: ' . $error->getMessage());
    header('Location: index.php?estado=error_bd');
    exit;
}

// Regresar al formulario
header('Location: index.php?estado=guardado');
exit;
