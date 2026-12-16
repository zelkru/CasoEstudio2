<?php
require_once __DIR__ . '/../layout.php';
require_once __DIR__ . '/../../Controller/CasasController.php';

$casas = [];
$errorConsulta = false;

try {
    $casas = ConsultarCasas();
} catch (Throwable $error) {
    error_log('Error al consultar las casas: ' . $error->getMessage());
    $errorConsulta = true;
}

$alquilerExitoso = ($_GET['alquiler'] ?? '') === 'exitoso';
?>
<?php IncluirCSS('Consulta de casas | Alquiler de casas'); ?>
<body class="bg-light">
    <?php MostrarMenu(); ?>

    <main class="container py-5">
        <div class="p-4 p-md-5 mb-4 bg-white rounded-3 shadow-sm">
            <h1 class="h3 fw-bold mb-1"><i class="bi bi-table me-2" aria-hidden="true"></i>Consulta de casas</h1>
            <p class="text-muted mb-4">Casas con precio mensual entre ₡115.000 y ₡180.000.</p>

            <?php if ($alquilerExitoso) { ?>
                <div class="alert alert-success" role="alert">La casa se alquiló correctamente.</div>
            <?php } ?>

            <?php if ($errorConsulta) { ?>
                <div class="alert alert-danger" role="alert">No se pudo consultar la información de las casas.</div>
            <?php } else { ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th scope="col"><i class="bi bi-house-door me-2" aria-hidden="true"></i>Descripción</th>
                                <th scope="col" class="text-end"><i class="bi bi-cash-stack me-2" aria-hidden="true"></i>Precio mensual</th>
                                <th scope="col"><i class="bi bi-person me-2" aria-hidden="true"></i>Usuario del alquiler</th>
                                <th scope="col" class="text-center"><i class="bi bi-info-circle me-2" aria-hidden="true"></i>Estado</th>
                                <th scope="col"><i class="bi bi-calendar-event me-2" aria-hidden="true"></i>Fecha de alquiler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($casas)) { ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No hay casas para mostrar.</td>
                                </tr>
                            <?php } ?>

                            <?php foreach ($casas as $casa) {
                                $estado = $casa['Estado'] ?? '';
                                $precio = '₡' . number_format((float) $casa['PrecioCasa'], 0, ',', '.');
                                $usuario = $casa['UsuarioAlquiler'] ?? '';
                                $fecha = $casa['FechaAlquiler'] !== null ? date('d/m/Y', strtotime($casa['FechaAlquiler'])) : '';
                                $claseEstado = $estado === 'Disponible' ? 'bg-success' : 'bg-secondary';
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($casa['DescripcionCasa'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="text-end"><?php echo $precio; ?></td>
                                    <td><?php echo htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="text-center">
                                        <span class="badge <?php echo $claseEstado; ?>"><?php echo htmlspecialchars($estado, ENT_QUOTES, 'UTF-8'); ?></span>
                                    </td>
                                    <td><?php echo $fecha; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </main>

    <?php MostrarFooter(); ?>
    <?php IncluirJS(); ?>
</body>
</html>
