<?php

require_once __DIR__ . '/Conexion.php';

// El usuario y la fecha vienen como null cuando la casa está disponible.
function ConsultarCasasModel(): array
{
    return EjecutarConsultaCasasModel('CALL spConsultarCasas()');
}

function ConsultarCasasDisponiblesModel(): array
{
    return EjecutarConsultaCasasModel('CALL spConsultarCasasDisponibles()');
}

// El precio viene como texto con dos decimales, o null si la casa no existe.
function ConsultarPrecioCasaModel(int|string $idCasa): ?string
{
    $casas = EjecutarConsultaCasasModel('CALL spConsultarPrecioCasa(?)', 's', (string) $idCasa);
    return $casas[0]['PrecioCasa'] ?? null;
}

// Devuelve ALQUILADA, CASA_RESERVADA, CASA_INEXISTENTE o USUARIO_INVALIDO.
// Los errores de MySQL se pasan al controlador como excepciones.
function AlquilarCasaModel(int|string $idCasa, string $usuarioAlquiler): string
{
    $filas = EjecutarConsultaCasasModel('CALL spAlquilarCasa(?, ?)', 'ss', (string) $idCasa, $usuarioAlquiler);
    return $filas[0]['Resultado'] ?? throw new UnexpectedValueException('El procedimiento no devolvió el resultado del alquiler.');
}

function EjecutarConsultaCasasModel(string $sql, string $tipos = '', string ...$parametros): array
{
    $context = Conectar();
    $sentencia = null;
    $resultado = null;

    try {
        $sentencia = $context->prepare($sql);
        if ($parametros !== []) {
            $sentencia->bind_param($tipos, ...$parametros);
        }

        $sentencia->execute();
        $resultado = $sentencia->get_result();
        if ($resultado === false) {
            throw new UnexpectedValueException('El procedimiento no devolvió un conjunto de resultados.');
        }

        return $resultado->fetch_all(MYSQLI_ASSOC);
    } finally {
        if ($resultado instanceof mysqli_result) {
            $resultado->free();
        }
        $sentencia?->close();
        Cerrar($context);
    }
}
