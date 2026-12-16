<?php

require_once __DIR__ . '/../Model/CasasModel.php';

// Respuesta al botón btnAlquilar
if (isset($_POST['btnAlquilar']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $estadoAlquiler = ProcesarSolicitudAlquiler(
        $_POST['IdCasa'] ?? null,
        $_POST['UsuarioAlquiler'] ?? null
    );

    if ($estadoAlquiler === 'ALQUILADA') {
        header('Location: ../View/Casas/consultaCasas.php?alquiler=exitoso');
    } else {
        header('Location: ../View/Casas/alquilerCasas.php?resultado=' . urlencode($estadoAlquiler));
    }
    exit;
}


// Función para consultar las casas
function ConsultarCasas(): array
{
    return ConsultarCasasModel();
}

// Función para consultar únicamente las casas disponibles
function ConsultarCasasDisponibles(): array
{
    return ConsultarCasasDisponiblesModel();
}

// Función para consultar el precio de la casa - Devuelve null si no existe el ID
function ConsultarPrecioCasa(mixed $idCasa): ?string
{
    $idValidado = filter_var($idCasa, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($idValidado === false) {
        return null;
    }

    return ConsultarPrecioCasaModel($idValidado);
}

/** Valida los datos del formulario y delega el alquiler al procedimiento almacenado. */
function ProcesarSolicitudAlquiler(mixed $idCasa, mixed $usuarioAlquiler): string
{
    // En esta sección el ID es inválido
    $idValidado = filter_var($idCasa, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($idValidado === false) {
        return 'ID_INVALIDO';
    }

    // En esta sección el usuario es inválido
    if (!is_string($usuarioAlquiler)) {
        return 'USUARIO_INVALIDO';
    }

    $usuarioAlquiler = trim($usuarioAlquiler);
    $longitudUsuario = function_exists('mb_strlen')
        ? mb_strlen($usuarioAlquiler, 'UTF-8')
        : preg_match_all('/./us', $usuarioAlquiler);

    // En esta sección se aplica Trim a la respuesta del usuario y valida que sean menos de 30 caracteres
        if ($longitudUsuario === false || $longitudUsuario > 30) {
        return 'USUARIO_INVALIDO';
    }

    try {
        // El SP valida espacios, existencia y disponibilidad de forma atómica.
        return AlquilarCasaModel($idValidado, $usuarioAlquiler);
    } catch (Throwable $error) {
        error_log('Error al procesar el alquiler: ' . $error->getMessage());
        return 'ERROR_INTERNO';
    }
}

// Endpoints simples para que la vista de alquiler consulte el precio por AJAX
$accion = $_GET['accion'] ?? $_POST['accion'] ?? null;

if ($accion === 'precio' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $precio = ConsultarPrecioCasa($_GET['idCasa'] ?? null);
        if ($precio === null) {
            http_response_code(404);
            echo json_encode(['error' => 'Casa no encontrada o ID inválido.']);
        } else {
            echo json_encode(['precio' => $precio]);
        }
    } catch (Throwable $error) {
        error_log('Error al consultar el precio de la casa: ' . $error->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'No se pudo consultar el precio de la casa.']);
    }
    exit;
}



