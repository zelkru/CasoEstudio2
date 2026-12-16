<?php
require_once __DIR__ . '/../layout.php';
?>
<?php IncluirCSS('Menú | Alquiler de casas'); ?>
<body class="bg-light">
    <?php MostrarMenu(); ?>

    <main class="container py-5">
        <div class="p-4 p-md-5 mb-4 bg-white rounded-3 shadow-sm">
            <div class="container-fluid py-3">
                <h1 class="display-5 fw-bold">Sistema de alquiler de casas</h1>
                <p class="col-md-9 fs-5">Seleccione una opción para consultar las casas disponibles o registrar un alquiler.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary btn-lg" href="../Casas/consultaCasas.php">Consultar casas</a>
                    <a class="btn btn-outline-primary btn-lg" href="../Casas/alquilerCasas.php">Alquilar una casa</a>
                </div>
            </div>
        </div>
    </main>

    <?php MostrarFooter(); ?>
    <?php IncluirJS(); ?>
</body>
</html>
