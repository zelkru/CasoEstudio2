<?php
require_once __DIR__ . '/../layout.php';
require_once __DIR__ . '/../../Controller/CasasController.php';

$casasDisponibles = [];
$errorConsulta = false;

try {
    $casasDisponibles = ConsultarCasasDisponibles();
} catch (Throwable $error) {
    error_log('Error al consultar las casas disponibles: ' . $error->getMessage());
    $errorConsulta = true;
}

// Mensajes según el resultado que devuelve CasasController al procesar el alquiler
$mensajesResultado = [
    'ID_INVALIDO' => 'Debe seleccionar una casa.',
    'USUARIO_INVALIDO' => 'Debe ingresar el usuario del alquiler (máximo 30 caracteres y no solo espacios).',
    'CASA_RESERVADA' => 'La casa seleccionada ya fue alquilada, seleccione otra casa.',
    'CASA_INEXISTENTE' => 'La casa seleccionada no existe.',
    'ERROR_INTERNO' => 'No se pudo registrar el alquiler, intente nuevamente.',
];

$resultado = $_GET['resultado'] ?? '';
$mensajeError = $mensajesResultado[$resultado] ?? null;
?>
<?php IncluirCSS('Alquiler de casas | Alquiler de casas'); ?>
<body class="bg-light">
    <?php MostrarMenu(); ?>

    <main class="container py-5">
        <div class="tarjeta-formulario w-100 mx-auto p-4 p-md-5 mb-4 bg-white rounded-3 shadow-sm">
            <h1 class="h3 fw-bold mb-1"><i class="bi bi-key me-2" aria-hidden="true"></i>Alquiler de casas</h1>
            <p class="text-muted mb-4">Seleccione una casa disponible e ingrese el usuario que realiza el alquiler.</p>

            <?php if ($mensajeError !== null) { ?>
                <div class="alert alert-danger" role="alert"><?php echo $mensajeError; ?></div>
            <?php } ?>

            <?php if ($errorConsulta) { ?>
                <div class="alert alert-danger" role="alert">No se pudo consultar la información de las casas.</div>
            <?php } else { ?>
                <form action="../../Controller/CasasController.php" method="POST" id="formAlquiler">

                    <div class="mb-3">
                        <label for="IdCasa" class="form-label"><i class="bi bi-house-door me-2" aria-hidden="true"></i>Casa</label>
                        <select id="IdCasa" name="IdCasa" class="form-select">
                            <option value="">Seleccione una casa</option>
                            <?php foreach ($casasDisponibles as $casa) { ?>
                                <option value="<?php echo $casa['IdCasa']; ?>">
                                    <?php echo htmlspecialchars($casa['DescripcionCasa'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="PrecioCasa" class="form-label"><i class="bi bi-cash-stack me-2" aria-hidden="true"></i>Precio mensual</label>
                        <input type="text" id="PrecioCasa" class="form-control" readonly tabindex="-1">
                        <div id="errorPrecio" class="text-danger small mt-1"></div>
                    </div>

                    <div class="mb-4">
                        <label for="UsuarioAlquiler" class="form-label"><i class="bi bi-person me-2" aria-hidden="true"></i>Usuario del alquiler</label>
                        <input type="text" id="UsuarioAlquiler" name="UsuarioAlquiler" class="form-control" maxlength="30">
                    </div>

                    <button type="submit" id="btnAlquilar" name="btnAlquilar" class="btn btn-primary"><i class="bi bi-check2-circle me-2" aria-hidden="true"></i>Alquilar</button>

                </form>
            <?php } ?>
        </div>
    </main>

    <?php MostrarFooter(); ?>
    <?php IncluirJS(); ?>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.21.0/dist/jquery.validate.min.js"></script>
    <script src="../assets/js/alquilerCasas.js"></script>
</body>
</html>
