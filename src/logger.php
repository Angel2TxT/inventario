<?php

function obtenerRutaLog(): string
{
    return dirname(__DIR__) . '/logs/inventario.log';
}

function registrarLog(string $nivel, string $mensaje): void
{
    date_default_timezone_set('America/Mexico_City');

    $archivoLog = obtenerRutaLog();
    $directorioLogs = dirname($archivoLog);

    if (!is_dir($directorioLogs)) {
        @mkdir($directorioLogs, 0755, true);
    }

    $fechaHora = date('Y-m-d H:i:s');
    $nivelLimpio = strtoupper(trim($nivel));
    $mensajeLimpio = str_replace(["\r", "\n"], ' ', trim($mensaje));
    $linea = sprintf("[%s] %s | %s%s", $fechaHora, $nivelLimpio, $mensajeLimpio, PHP_EOL);

    @file_put_contents($archivoLog, $linea, FILE_APPEND);
}

function leerLineasLog(int $limite = 100): array
{
    $archivoLog = obtenerRutaLog();

    if (!is_file($archivoLog) || !is_readable($archivoLog)) {
        return [];
    }

    $lineas = @file($archivoLog, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if (!is_array($lineas)) {
        return [];
    }

    return array_reverse(array_slice($lineas, -$limite));
}
