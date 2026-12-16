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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
HTML;
}

function MostrarMenu(): void
{
    echo <<<'HTML'
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="../Inicio/menu.php">Alquiler de Casas</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navegacionPrincipal" aria-controls="navegacionPrincipal" aria-expanded="false" aria-label="Mostrar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navegacionPrincipal">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../Casas/consultaCasas.php">Consulta de casas</a>
                <a class="nav-link" href="../Casas/alquilerCasas.php">Alquiler de casas</a>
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
    echo <<<'HTML'
<footer class="container py-4 mt-5 border-top text-center text-muted">
    <small>Caso de Estudio 2 · Alquiler de casas</small>
</footer>
HTML;
}
