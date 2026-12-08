<?php

require_once __DIR__ . '/src/logger.php';

$lineas = leerLineasLog(100);
$eventos = [];

foreach ($lineas as $linea) {
    if (preg_match('/^\[([^\]]+)\]\s+(\w+)\s*\|\s*(.*)$/', $linea, $coincidencias)) {
        $eventos[] = [
            'fecha' => $coincidencias[1],
            'nivel' => strtoupper($coincidencias[2]),
            'mensaje' => $coincidencias[3],
        ];
    } else {
        $eventos[] = [
            'fecha' => '-',
            'nivel' => 'INFO',
            'mensaje' => $linea,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de eventos (Log) - INVENTARIO</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header class="encabezado">
        <div class="contenido-encabezado encabezado-barra">
            <div>
                <p class="etiqueta">GPDS · MONITOREO</p>
                <h1>REGISTRO DE LOG</h1>
                <p>Archivo: logs/inventario.log</p>
            </div>
            <a href="index.php" class="enlace-encabezado">Volver al inventario</a>
        </div>
    </header>

    <main class="contenedor contenedor-unico">
        <section class="tarjeta">
            <div class="titulo-listado">
                <div>
                    <h2>Eventos registrados</h2>
                    <p class="descripcion">
                        <span class="insignia-total">
                            Total de eventos: <?php echo count($eventos); ?>
                        </span>
                    </p>
                </div>
            </div>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha y hora</th>
                            <th>Nivel</th>
                            <th>Mensaje</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($eventos) === 0): ?>
                            <tr>
                                <td colspan="3" class="sin-registros">
                                    Aún no hay eventos registrados en el archivo log.
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($eventos as $evento): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($evento['fecha']); ?></td>
                                <td>
                                    <?php if ($evento['nivel'] === 'ERROR'): ?>
                                        <span class="estado agotado">ERROR</span>
                                    <?php else: ?>
                                        <span class="estado disponible">INFO</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($evento['mensaje']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>
        U1. Planeación del proceso de desarrollo de software · Monitoreo y Logs
    </footer>
</body>
</html>
