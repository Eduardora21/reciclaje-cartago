<?php
require_once __DIR__ . '/../config/autenticacion.php';

// Redirigimos antes de consultar la base si no hay una sesión iniciada.
if (!adminEnSesion()) {
    header('Location: /admin/login.php');
    exit;
}

$tituloPagina = 'Panel de administración | Reciclaje Cartago';
$puntos = [];
$errorCarga = false;
$administrador = null;

function escapar(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
    require __DIR__ . '/../config/database.php';
    $administrador = exigirAdministrador($conexion);
    $consulta = $conexion->query(
        'SELECT id, nombre, direccion, tipo, activo FROM puntos_acopio ORDER BY nombre ASC'
    );
    $puntos = $consulta->fetchAll();
} catch (PDOException $error) {
    error_log($error->getMessage());
    header('Cache-Control: no-store');
    http_response_code(503);
    $errorCarga = true;
}

$publicados = count(array_filter($puntos, static fn(array $p): bool => (bool) $p['activo']));
require __DIR__ . '/../views/layouts/header.php';
?>
<section class="catalogo-presentacion">
    <div class="container">
        <p class="catalogo-etiqueta">Administración del directorio</p>
        <h1>Panel de administración</h1>
        <p class="catalogo-descripcion mb-0">Consulta los puntos registrados y su estado de publicación.</p>
    </div>
</section>
<section class="container py-5">
    <?php if ($errorCarga): ?>
        <div class="alert alert-danger" role="alert">No pudimos cargar el panel. Intenta nuevamente más tarde.</div>
    <?php else: ?>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <p class="mb-0">Sesión de <strong><?= escapar($administrador['nombre']) ?></strong></p>
            <form action="/admin/logout.php" method="post">
                <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
                <button class="btn btn-outline-success" type="submit">Cerrar sesión</button>
            </form>
        </div>
        <div class="row g-3 mb-4">
            <?php foreach (['Puntos registrados' => count($puntos), 'Publicados' => $publicados, 'Inactivos' => count($puntos) - $publicados] as $etiqueta => $cantidad): ?>
                <div class="col-md-4">
                    <div class="tarjeta-servicio p-4">
                        <h2 class="h6 text-secondary"><?= escapar($etiqueta) ?></h2>
                        <p class="h2 fw-bold text-success mb-0"><?= $cantidad ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="tarjeta-servicio">
            <h2 class="h4 text-success fw-bold mb-4">Puntos de acopio</h2>
            <?php if (empty($puntos)): ?>
                <p>Aún no hay puntos registrados.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <caption class="visually-hidden">Puntos registrados y estado de publicación</caption>
                        <thead><tr>
                            <th scope="col">Nombre y ubicación</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Ficha pública</th>
                        </tr></thead>
                        <tbody>
                            <?php foreach ($puntos as $punto): ?>
                                <tr>
                                    <td>
                                        <strong><?= escapar($punto['nombre']) ?></strong>
                                        <div class="small text-secondary mt-1"><?= escapar($punto['direccion']) ?></div>
                                    </td>
                                    <td><?= $punto['tipo'] === 'campana_mensual' ? 'Campaña mensual' : 'Centro de acopio' ?></td>
                                    <td><span class="badge <?= $punto['activo'] ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= $punto['activo'] ? 'Publicado' : 'Inactivo' ?></span></td>
                                    <td>
                                        <?php if ($punto['activo']): ?>
                                            <a href="/punto-acopio.php?id=<?= (int) $punto['id'] ?>" class="btn btn-outline-success btn-sm"
                                               aria-label="<?= escapar('Ver ficha de ' . $punto['nombre']) ?>">Ver ficha</a>
                                        <?php else: ?>
                                            <span class="small text-secondary">No publicada</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../views/layouts/footer.php'; ?>
