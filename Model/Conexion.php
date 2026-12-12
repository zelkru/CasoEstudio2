<?php

function Conectar(): mysqli
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $puerto = getenv('DB_PORT') ?: '3307';
    $usuario = getenv('DB_USER') ?: 'root';
    $contrasenna = (string) getenv('DB_PASSWORD');

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $context = new mysqli($host, $usuario, $contrasenna, 'CasoEstudioMN', (int) $puerto);

    try {
        $context->set_charset('utf8mb4');
        $context->query("SET SESSION sql_mode = CONCAT_WS(',', NULLIF(@@SESSION.sql_mode, ''), 'STRICT_TRANS_TABLES')");
    } catch (mysqli_sql_exception $excepcion) {
        Cerrar($context);
        throw $excepcion;
    }

    return $context;
}

function Cerrar(mysqli $context): void
{
    $context->close();
}
