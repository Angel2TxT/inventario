<?php

function registrarLog(string $nivel, string $mensaje): void
{
    $directorioLogs = __DIR__ . '/../logs';

    if (!is_dir($directorioLogs)) {
        @mkdir($directorioLogs, 0755, true);
    }

    $archivoLog = $directorioLogs . '/inventario.log';
    $fechaHora = date('Y-m-d H:i:s');
    $nivelLimpio = strtoupper(trim($nivel));
    $mensajeLimpio = str_replace(["\r", "\n"], ' ', trim($mensaje));
    $linea = sprintf("[%s] %s | %s%s", $fechaHora, $nivelLimpio, $mensajeLimpio, PHP_EOL);

    @file_put_contents($archivoLog, $linea, FILE_APPEND | LOCK_EX);
}
