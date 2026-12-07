<?php

require_once __DIR__ . '/config/conexion.php';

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
    header('Location: index.php');
    exit;
}

$sentencia = $conexion->prepare(
    'DELETE FROM productos WHERE id = :id'
);

$sentencia->execute([
    'id' => (int) $idValido
]);

header('Location: index.php?estado=eliminado');
exit;
