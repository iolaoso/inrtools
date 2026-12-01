<?php

include_once __DIR__ . '/../../../backend/config.php';
include BASE_PATH . 'backend/session.php';

?>

<!DOCTYPE html>
<html lang="es">

<?php include_once BASE_PATH . 'frontend/partials/head.php'; ?>

<body>
<?php include BASE_PATH . 'frontend/partials/header.php'; ?>
<div class="d-flex">
    <?php include BASE_PATH . 'frontend/partials/sidebar.php'; ?>
    <main class="content p-3" id="main-content">
        <!-- CABECERA -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-primary shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="display-6 tituloPagina mb-1">
                                    ADMINISTRACIÓN DE REGLAS DE ACCESO
                                </h1>
                                <p class="text-muted mb-0">
                                    Gestión de permisos por rol, dirección y usuario mediante reglas de acceso.
                                </p>
                            </div>
                            <div>
                                <button
                                    class="btn btn-primary"
                                    id="btnAuditoria">
                                    <i class="fas fa-user-shield"></i>
                                    Auditoría de Accesos
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- KPI -->
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="card border-primary shadow-sm">
                    <div class="card-body text-center">
                        <small class="text-muted">
                            Menús
                        </small>
                        <h2 id="kpiMenus">
                            0
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-success shadow-sm">
                    <div class="card-body text-center">
                        <small class="text-muted">
                            Reglas
                        </small>
                        <h2
                            id="kpiReglas"
                            class="text-success">
                            0
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning shadow-sm">
                    <div class="card-body text-center">
                        <small class="text-muted">
                            Roles Utilizados
                        </small>
                        <h2
                            id="kpiRoles"
                            class="text-warning">
                            0
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-danger shadow-sm">
                    <div class="card-body text-center">
                        <small class="text-muted">
                            Usuarios Específicos
                        </small>
                        <h2
                            id="kpiUsuarios"
                            class="text-danger">
                            0
                        </h2>
                    </div>
                </div>
            </div>
        </div>
        <!-- TABLA PRINCIPAL -->
        <div class="row">
            <div class="col-12">
                <div class="card border-secondary shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        Menús del sistema
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table
                                id="tblMenus"
                                class="table table-bordered table-hover table-striped table-sm align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="70">
                                            ID
                                        </th>
                                        <th width="80">
                                            Padre
                                        </th>
                                        <th>
                                            Menú
                                        </th>
                                        <th width="120">
                                            Reglas
                                        </th>
                                        <th width="130">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- MODAL ADMINISTRAR REGLAS -->
<div class="modal fade" id="modalReglas" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    Reglas de acceso
                </h5>
                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar">
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="menu_id">
                <div class="d-flex justify-content-between mb-3">
                    <h6 class="mb-0" id="lblMenu"> </h6>
                    <button class="btn btn-success btn-sm" id="btnNuevaRegla">
                        <i class="fas fa-plus"></i>Nueva Regla
                    </button>
                </div>
                <div id="panelRegla" class="card border-success mb-3 d-none">
                    <div class="card-header bg-success text-white">
                        Regla de acceso
                    </div>
                    <div class="card-body">
                        <input type="hidden" id="regla_id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre de la Regla</label>
                                <input type="text" id="nombreRegla" class="form-control" style="text-transform:uppercase">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Efecto</label>
                                <select id="efecto" class="form-select">
                                    <option value="ALLOW">ALLOW</option>
                                    <option value="DENY">DENY</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Descripción
                                </label>
                                <textarea id="descripcion" rows="2" class="form-control">                               </textarea>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Rol</label>
                                <select id="rol_id" class="form-select">
                                    <option value="">-- Seleccione --</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Dirección</label>
                                <select id="direccion_id" class="form-select">
                                    <option value="">-- Seleccione --</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Usuario</label>
                                <select id="user_id" class="form-select">
                                    <option value="">-- Seleccione --</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button class="btn btn-secondary" id="btnCancelarRegla">
                            Cancelar
                        </button>
                        <button class="btn btn-success" id="btnGuardarRegla">
                            Guardar
                        </button>
                    </div>
                </div>
                <table id="tblReglas" class="table table-bordered table-hover table-striped table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Rol</th>
                            <th>Dirección</th>
                            <th>Usuario</th>
                            <th>Efecto</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- AUDITORIA -->
<div
    class="modal fade"
    id="modalAuditoria"
    tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">
                    Auditoría de Accesos
                </h5>
                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table
                        id="tblAuditoria"
                        class="table table-bordered table-striped table-hover table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Nombre</th>
                                <th>Dirección</th>
                                <th>Menú</th>
                                <th>ID Regla</th>
                                <th>Regla</th>
                                <th>Efecto</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<div
    id="base_url"
    data-base-url="<?= $base_url ?>">
</div>

<?php include BASE_PATH . 'frontend/partials/footer.php'; ?>
<?php include BASE_PATH . 'frontend/partials/scripts.php'; ?>

<script>

const base_url =
    document.getElementById('base_url')
            .dataset
            .baseUrl;

</script>

<script src="<?= $base_url ?>/assets/js/permisos_roles/permisos_roles.js"></script>

</body>
</html>