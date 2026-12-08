<?php

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = $_POST['id'] ?? '';

$idValido = filter_var(
    $id,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($idValido === false) {
    registrarLog('ERROR', "Intento de eliminación con ID inválido: $id");
    header('Location: index.php');
    exit;
}

try {
    $sentencia = $conexion->prepare(
        'DELETE FROM productos WHERE id = :id'
    );

    $sentencia->execute([
        'id' => (int) $idValido
    ]);

    registrarLog('INFO', "Producto eliminado correctamente (ID: $idValido)");
} catch (PDOException $error) {
    registrarLog('ERROR', 'No fue posible eliminar el producto: ' . $error->getMessage());
    header('Location: index.php?estado=error_bd');
    exit;
}

header('Location: index.php?estado=eliminado');
exit;
