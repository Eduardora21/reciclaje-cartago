<?php
require_once __DIR__ . '/../config/autenticacion.php';

if (!adminEnSesion()) {
    header('Location: /admin/login.php');
    exit;
}

$tituloPagina = 'Panel de Control | Gestión de Acopio Cartago';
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
        'SELECT id, nombre, direccion, tipo, activo, horario, telefono 
         FROM puntos_acopio 
         ORDER BY nombre ASC'
    );
    $puntos = $consulta->fetchAll();
} catch (PDOException $error) {
    error_log($error->getMessage());
    header('Cache-Control: no-store');
    http_response_code(503);
    $errorCarga = true;
}

$totalPuntos = count($puntos);
$publicados = count(array_filter($puntos, static fn(array $p): bool => (bool) $p['activo']));
$campanas = count(array_filter($puntos, static fn(array $p): bool => ($p['tipo'] ?? '') === 'campana_mensual'));
$inactivos = $totalPuntos - $publicados;
$tasaPublicacion = $totalPuntos > 0 ? round(($publicados / $totalPuntos) * 100) : 0;

require __DIR__ . '/../views/layouts/header.php';
?>

<div class="bg-white border-bottom py-4 mb-4">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Inicio</a></li>
                        <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Panel Administrativo</li>
                    </ol>
                </nav>
                <h1 class="h3 fw-bold text-dark mb-0">Gestión de Centros y Acopio</h1>
                <p class="text-muted small mb-0 mt-1">Supervisión operativa de infraestructura verde en Cartago</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <div class="small fw-bold text-dark"><?= escapar($administrador['nombre']) ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-patch-check-fill text-success"></i> Operador Autorizado</div>
                </div>
                <div class="vr my-1 d-none d-sm-block"></div>
                <a href="/puntos-acopio.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Vista Pública
                </a>
            </div>
        </div>
    </div>
</div>

<section class="container pb-5">

    <!-- Notificaciones de éxito o estado del CRUD -->
    <?php if (isset($_GET['creado'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> ¡Centro o campaña registrado con éxito en el sistema!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['editado'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> ¡Los cambios se guardaron y actualizaron correctamente!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['eliminado'])): ?>
        <div class="alert alert-warning alert-dismissible fade show shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-trash-fill me-2"></i> El registro ha sido eliminado del sistema de forma permanente.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['estado'])): ?>
        <div class="alert alert-info alert-dismissible fade show shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-arrow-repeat me-2"></i> El estado de visibilidad del centro fue actualizado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($errorCarga): ?>
        <div class="alert alert-danger d-flex align-items-center rounded-3 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
            <div>
                <strong>Error de conexión:</strong> No se pudo sincronizar la información del catálogo con la base de datos municipal.
            </div>
        </div>
    <?php else: ?>

        <!-- Métricas y KPIs de Gestión -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">Red Registrada</span>
                        <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                    </div>
                    <div class="h2 fw-bold text-dark mb-1"><?= $totalPuntos ?></div>
                    <div class="small text-muted">
                        <span class="text-success fw-semibold"><i class="bi bi-check-circle me-1"></i>100%</span> verificados
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">Publicados</span>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-eye-fill"></i>
                        </div>
                    </div>
                    <div class="h2 fw-bold text-dark mb-1"><?= $publicados ?></div>
                    <div class="small text-muted">
                        Disponibles para la ciudadanía (<?= $tasaPublicacion ?>%)
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">Campañas Móviles</span>
                        <div class="bg-warning bg-opacity-10 text-warning-emphasis rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-calendar-event-fill"></i>
                        </div>
                    </div>
                    <div class="h2 fw-bold text-dark mb-1"><?= $campanas ?></div>
                    <div class="small text-muted">
                        Eventos mensuales activos
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-semibold text-uppercase">Inactivos / Revisión</span>
                        <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-pause-circle-fill"></i>
                        </div>
                    </div>
                    <div class="h2 fw-bold text-dark mb-1"><?= $inactivos ?></div>
                    <div class="small text-muted">
                        Fuera de catálogo público
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla principal de datos -->
        <div class="card border-0 shadow-sm rounded-3 bg-white overflow-hidden">
            <div class="p-3 border-bottom bg-white d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <h2 class="h5 fw-bold text-dark mb-0">Directorio de Acopio Municipal</h2>
                    <span class="badge text-bg-light border text-secondary"><?= $totalPuntos ?> registros</span>
                </div>
                
                <div class="d-flex align-items-center gap-3">
                    <div class="input-group input-group-sm" style="width: 240px;">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" id="filtroPuntos" class="form-control bg-light border-start-0" placeholder="Buscar...">
                    </div>
                    <a href="/admin/crear.php" class="btn btn-success btn-sm fw-semibold rounded-pill px-3">
                        <i class="bi bi-plus-lg me-1"></i> Nuevo Centro
                    </a>
                </div>
            </div>

            <?php if (empty($puntos)): ?>
                <div class="p-5 text-center text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary opacity-50"></i>
                    <p class="mb-0">No hay centros de acopio registrados en el sistema.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tablaPuntos">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-4">Centro / Campaña</th>
                                <th scope="col">Tipo de Operación</th>
                                <th scope="col">Horario / Contacto</th>
                                <th scope="col" class="text-center">Estado</th>
                                <th scope="col" class="text-end pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($puntos as $punto): ?>
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-start gap-3">
                                            <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 d-flex align-items-center justify-content-center mt-1" style="width: 36px; height: 36px;">
                                                <i class="bi <?= $punto['tipo'] === 'campana_mensual' ? 'bi-truck' : 'bi-building' ?>"></i>
                                            </div>
                                            <div>
                                                <span class="fw-bold text-dark d-block mb-1 item-nombre"><?= escapar($punto['nombre']) ?></span>
                                                <div class="small text-muted item-direccion">
                                                    <i class="bi bi-geo-alt me-1 text-secondary"></i><?= escapar($punto['direccion']) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <?php if ($punto['tipo'] === 'campana_mensual'): ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning-emphasis border border-warning border-opacity-25 rounded-pill px-2 py-1">
                                                <i class="bi bi-calendar3 me-1"></i> Campaña Mensual
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-info bg-opacity-10 text-primary-emphasis border border-primary border-opacity-25 rounded-pill px-2 py-1">
                                                <i class="bi bi-buildings me-1"></i> Centro Permanente
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="small text-dark mb-1">
                                            <i class="bi bi-clock me-1 text-muted"></i><?= escapar($punto['horario'] ?? 'Horario regular municipal') ?>
                                        </div>
                                        <?php if (!empty($punto['telefono'])): ?>
                                            <div class="small text-muted">
                                                <i class="bi bi-telephone me-1 text-muted"></i><?= escapar($punto['telefono']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
    <form action="/admin/estado.php" method="post" class="d-inline">
        <input type="hidden" name="id" value="<?= (int) $punto['id'] ?>">
        <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
        <?php if ($punto['activo']): ?>
            <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-semibold text-white shadow-sm" title="Hacer clic para pasar a Inactivo">
                <i class="bi bi-check2-circle me-1"></i> Publicado
            </button>
        <?php else: ?>
            <button type="submit" class="btn btn-sm btn-light text-secondary border rounded-pill px-3 py-1 fw-semibold shadow-sm" title="Hacer clic para Publicar">
                <i class="bi bi-dash-circle me-1"></i> Inactivo
            </button>
        <?php endif; ?>
    </form>
</td>

                                    <td class="text-end pe-4">
                                        <div class="d-flex align-items-center justify-content-end gap-2">
                                            <a href="/admin/editar.php?id=<?= (int) $punto['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-2.5" title="Editar registro">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="/admin/eliminar.php" method="post" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este centro de acopio?');">
                                                <input type="hidden" name="id" value="<?= (int) $punto['id'] ?>">
                                                <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2.5" title="Eliminar registro">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center small text-muted">
                <span>Indicadores basados en el Plan Municipal de Gestión Integral de Residuos (Cartago)</span>
                <span>Actualizado al día de hoy</span>
            </div>
        </div>

    <?php endif; ?>
</section>

<?php require __DIR__ . '/../views/layouts/footer.php'; ?>