<?php


function IncluirCSS(string $titulo = 'Caso Estudio 2'): void
{
    $tituloSeguro = htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8');
    echo <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$tituloSeguro}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300..800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/main.css" rel="stylesheet">
</head>
HTML;
}

function MostrarMenu(): void
{
    $pagina = basename($_SERVER['SCRIPT_NAME']);
    $consulta = $pagina === 'consultaCasas.php' ? ' active" aria-current="page' : '';
    $alquiler = $pagina === 'alquilerCasas.php' ? ' active" aria-current="page' : '';

    echo <<<HTML
<nav class="navbar navbar-expand-lg navbar-dark bg-primary py-3">
    <div class="container">
        <a class="logo" href="../Inicio/menu.php">Casas<span>MN</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navegacionPrincipal" aria-controls="navegacionPrincipal" aria-expanded="false" aria-label="Mostrar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navegacionPrincipal">
            <div class="navbar-nav ms-auto gap-lg-2 pt-3 pt-lg-0">
                <a class="nav-link{$consulta}" href="../Casas/consultaCasas.php"><i class="bi bi-table me-2" aria-hidden="true"></i>Consulta de casas</a>
                <a class="nav-link{$alquiler}" href="../Casas/alquilerCasas.php"><i class="bi bi-key me-2" aria-hidden="true"></i>Alquiler de casas</a>
            </div>
        </div>
    </div>
</nav>
HTML;
}

function IncluirJS(): void
{
    echo <<<'HTML'
<script src="https://cdn.jsdelivr.net/npm/jquery@4.0.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
HTML;
}

function MostrarFooter(): void
{
    $anno = date('Y');

    echo <<<HTML
<footer class="pie bg-primary text-white py-4 mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <a class="logo" href="../Inicio/menu.php">Casas<span>MN</span></a>
        <div class="d-flex gap-4">
            <a href="../Casas/consultaCasas.php"><i class="bi bi-table me-1" aria-hidden="true"></i>Consulta</a>
            <a href="../Casas/alquilerCasas.php"><i class="bi bi-key me-1" aria-hidden="true"></i>Alquiler</a>
        </div>
        <small>&copy; {$anno} · Caso de Estudio 2 · Grupo 6</small>
    </div>
</footer>
HTML;
}
