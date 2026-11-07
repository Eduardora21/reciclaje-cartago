<?php
require_once __DIR__ . '/../config/autenticacion.php';

if (!adminEnSesion()) {
    header('Location: /admin/login.php');
    exit;
}

$tituloPagina = 'Editar Centro | Panel Administrativo';
$error = '';

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../models/PuntoAcopio.php';

$modelo = new PuntoAcopio($conexion);
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: /admin/index.php');
    exit;
}

// Obtenemos los datos actuales del punto
$stmt = $conexion->prepare('SELECT * FROM puntos_acopio WHERE id = :id');
$stmt->execute(['id' => $id]);
$punto = $stmt->fetch();

if (!$punto) {
    header('Location: /admin/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValido($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('Solicitud no válida (CSRF token inválido).');
    }

    $datos = [
        'nombre' => trim($_POST['nombre'] ?? ''),
        'direccion' => trim($_POST['direccion'] ?? ''),
        'distrito' => trim($_POST['distrito'] ?? ''),
        'horario' => trim($_POST['horario'] ?? ''),
        'telefono' => trim($_POST['telefono'] ?? ''),
        'tipo' => $_POST['tipo'] ?? 'centro_acopio',
        'activo' => isset($_POST['activo']) ? 1 : 0,
        'whatsapp' => trim($_POST['whatsapp'] ?? ''),
        'fuente_url' => trim($_POST['fuente_url'] ?? ''),
        'canal_url' => $punto['canal_url'],
        'canal_etiqueta' => $punto['canal_etiqueta'],
    ];

    if ($datos['nombre'] === '' || $datos['direccion'] === '') {
        $error = 'El nombre y la dirección son obligatorios.';
    } else {
        if ($modelo->actualizar($id, $datos)) {
            header('Location: /admin/index.php?editado=1');
            exit;
        } else {
            $error = 'Ocurrió un error al actualizar el registro.';
        }
    }
}

require __DIR__ . '/../views/layouts/header.php';
?>

<div class="bg-white border-bottom py-4 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="/admin/index.php" class="text-decoration-none text-muted">Panel Administrativo</a></li>
                <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Editar Registro</li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold text-dark mb-0">Editar: <?= htmlspecialchars($punto['nombre'], ENT_QUOTES, 'UTF-8') ?></h1>
    </div>
</div>

<section class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form action="/admin/editar.php?id=<?= $id ?>" method="post">
                    <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">

                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-semibold">Nombre del Centro o Campaña <span class="text-danger">*</span></label>
                        <input type="text" id="nombre" name="nombre" class="form-control" required maxlength="150" value="<?= htmlspecialchars($punto['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="tipo" class="form-label fw-semibold">Tipo de Establecimiento</label>
                            <select id="tipo" name="tipo" class="form-select">
                                <option value="centro_acopio" <?= $punto['tipo'] === 'centro_acopio' ? 'selected' : '' ?>>Centro Fijo Permanente</option>
                                <option value="campana_mensual" <?= $punto['tipo'] === 'campana_mensual' ? 'selected' : '' ?>>Campaña Mensual / Móvil</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="distrito" class="form-label fw-semibold">Distrito</label>
                            <input type="text" id="distrito" name="distrito" class="form-control" value="<?= htmlspecialchars($punto['distrito'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="direccion" class="form-label fw-semibold">Dirección Exacta <span class="text-danger">*</span></label>
                        <textarea id="direccion" name="direccion" class="form-control" rows="2" required><= htmlspecialchars($punto['direccion'], ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="horario" class="form-label fw-semibold">Horario de Atención</label>
                            <input type="text" id="horario" name="horario" class="form-control" value="<?= htmlspecialchars($punto['horario'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="telefono" class="form-label fw-semibold">Teléfono de Contacto</label>
                            <input type="text" id="telefono" name="telefono" class="form-control" value="<?= htmlspecialchars($punto['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="whatsapp" class="form-label fw-semibold">WhatsApp (Opcional)</label>
                            <input type="text" id="whatsapp" name="whatsapp" class="form-control" value="<?= htmlspecialchars($punto['whatsapp'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="fuente_url" class="form-label fw-semibold">Sitio Web o Fuente (Opcional)</label>
                            <input type="url" id="fuente_url" name="fuente_url" class="form-control" value="<?= htmlspecialchars($punto['fuente_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" id="activo" name="activo" value="1" class="form-check-input" <?= $punto['activo'] ? 'checked' : '' ?>>
                        <label for="activo" class="form-check-label fw-semibold">Publicado en el directorio público</label>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="/admin/index.php" class="text-decoration-none text-muted">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">Actualizar Registro</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../views/layouts/footer.php'; ?>