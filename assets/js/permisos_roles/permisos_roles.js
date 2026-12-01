async function cargarMenus() {
    try {
        const response = await fetch(
            `${base_url}/backend/permisos_roles/listarMenusPermisos.php`
        );
        const data = await response.json();
        if (!data.success) {
            throw new Error(data.message);
        }
        tblMenus.clear();
        tblMenus.rows.add(data.menus);
        tblMenus.draw();
        document.getElementById('kpiMenus').textContent = data.kpis.menus;
        document.getElementById('kpiReglas').textContent = data.kpis.reglas;
        document.getElementById('kpiRoles').textContent =  data.kpis.roles;
        document.getElementById('kpiUsuarios').textContent = data.kpis.usuarios;
    }
    catch(error) {
        console.error(error);
        mostrarToast(
            'Error cargando menús',
            'error');
    }
}

async function cargarCatalogos() {

    try {

        const response = await fetch(
            `${base_url}/backend/permisos_roles/obtenerCatalogos.php`
        );

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message);
        }

        cargarComboRoles(
            data.roles
        );

        cargarComboDirecciones(
            data.direcciones
        );

        cargarComboUsuarios(
            data.usuarios
        );

    }
    catch(error) {

        console.error(error);

        mostrarToast(
            'Error cargando catálogos',
            'error'
        );

    }

}

function cargarComboRoles(roles) {

    const combo =
        document.getElementById('rol_id');

    combo.innerHTML =
        '<option value="">-- Seleccione --</option>';

    roles.forEach(rol => {

        combo.insertAdjacentHTML(
            'beforeend',
            `
            <option value="${rol.id}">
                ${rol.nombre}
            </option>
            `
        );

    });

}

function cargarComboDirecciones(direcciones) {

    const combo =
        document.getElementById('direccion_id');

    combo.innerHTML =
        '<option value="">-- Seleccione --</option>';

    direcciones.forEach(direccion => {

        combo.insertAdjacentHTML(
            'beforeend',
            `
            <option value="${direccion.id}">
                ${direccion.nombre}
            </option>
            `
        );

    });

}

function cargarComboUsuarios(usuarios) {
    const combo = document.getElementById('user_id');
    combo.innerHTML ='<option value="">-- Seleccione --</option>';
    usuarios.forEach(usuario => {
        combo.insertAdjacentHTML(
            'beforeend',
            `
            <option value="${usuario.id}">
                ${usuario.nombre}
            </option>
            `
        );
    });
}

function mostrarToast(mensaje, tipo = 'success') {

    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: tipo,
        title: mensaje,
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true
    });

}

async function guardarRegla() {
    try {
        const data = {
            id:             Number(document.getElementById('regla_id').value || 0),
            menu_id:        Number(document.getElementById('menu_id').value),
            regla:          document.getElementById('nombreRegla').value.trim(),
            descripcion:    document.getElementById('descripcion').value.trim(),
            rol_id:         document.getElementById('rol_id').value || null,
            direccion_id:   document.getElementById('direccion_id').value || null,
            user_id:        document.getElementById('user_id').value || null,
            efecto:         document.getElementById('efecto').value
        };

        console.log(data);

        if (!data.regla) {
            mostrarToast('Debe ingresar una Regla','warning');
            return;
        }
        if (
            !data.rol_id &&
            !data.direccion_id &&
            !data.user_id
        ) {
            mostrarToast('Debe seleccionar Rol, Dirección o Usuario','warning');
            return;
        }

        const response = await fetch(
            `${base_url}/backend/permisos_roles/guardarRegla.php`,
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            }
        );

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message);
        }

        document.getElementById('panelRegla').classList.add('d-none');

        mostrarToast(result.message,'success');

        await cargarReglas(document.getElementById('menu_id').value);
        await cargarMenus();

        limpiarFormularioRegla();
    }
    catch (error) {
        console.error(error);
        mostrarToast(error.message,'error');

    }

}


let tblMenus;
function inicializarTablaMenus() {
    tblMenus = $('#tblMenus').DataTable({
        destroy: true,
        pageLength: 25,
        responsive: true,
        columns: [
            {data: 'id'},
            {
             data: 'padre',
             defaultContent: ''
            },
            {data: 'titulo'},
            {
             data: 'total_reglas',
             className: 'text-center'
            },
            {
             data: null,
             className: 'text-center',
             orderable: false,
             render: function(data) {
                return `
                        <button
                            class="btn btn-primary btn-sm btnAdministrar"
                            data-id="${data.id}"
                            data-titulo="${data.titulo}">
                            <i class="fas fa-shield-alt"></i>
                        </button>
                    `;
                }
            }
        ]
    });
}

$(document).on(
    'click',
    '.btnAdministrar',
    function() {

        const menuId =
            $(this).data('id');

        const titulo =
            $(this).data('titulo');

        $('#menu_id').val(
            menuId
        );

        $('#lblMenu').text(
            titulo
        );

        cargarReglas(menuId);

        $('#modalReglas').modal(
            'show'
        );

    }
);

$(document).ready(function() {
    inicializarTablaMenus();
    cargarMenus();
    cargarCatalogos();
});

async function cargarReglas(menuId) {

    try {

        const response = await fetch(
            `${base_url}/backend/permisos_roles/obtenerReglas.php?menu_id=${menuId}`
        );

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message);
        }

        const tbody =
            document.querySelector(
                '#tblReglas tbody'
            );

        tbody.innerHTML = '';

        data.reglas.forEach(regla => {

            let tipo = '';

            if (regla.user_id) {

                tipo = 'USUARIO';

            } else if (
                regla.rol_id &&
                regla.direccion_id
            ) {

                tipo = 'ROL + DIRECCIÓN';

            } else if (
                regla.rol_id
            ) {

                tipo = 'ROL';

            } else if (
                regla.direccion_id
            ) {

                tipo = 'DIRECCIÓN';

            }

            tbody.insertAdjacentHTML(
                'beforeend',
                `
                <tr>

                    <td>
                        ${regla.id}
                    </td>

                    <td>
                        ${regla.nombre ?? ''}
                    </td>

                    <td>
                        ${tipo}
                    </td>

                    <td>
                        ${regla.rol_nombre ?? ''}
                    </td>

                    <td>
                        ${regla.direccion_nombre ?? ''}
                    </td>

                    <td>
                        ${regla.usuario_nombre ?? ''}
                    </td>

                    <td>

                        <span class="badge ${
                            regla.efecto === 'ALLOW'
                                ? 'bg-success'
                                : 'bg-danger'
                        }">

                            ${regla.efecto}

                        </span>

                    </td>

                    <td class="text-center">

                        <button
                            class="btn btn-warning btn-sm btnEditarRegla"
                            data-id="${regla.id}">

                            <i class="fas fa-edit"></i>

                        </button>

                        <button
                            class="btn btn-danger btn-sm btnEliminarRegla"
                            data-id="${regla.id}">

                            <i class="fas fa-trash"></i>

                        </button>

                    </td>

                </tr>
                `
            );

        });

    }
    catch(error) {

        console.error(error);

        mostrarToast(
            'Error cargando reglas',
            'error'
        );

    }

}

function limpiarFormularioRegla() {

    $('#regla_id').val('');

    $('#nombre').val('');

    $('#descripcion').val('');

    $('#rol_id').val('');

    $('#direccion_id').val('');

    $('#user_id').val('');

    $('#efecto').val('ALLOW');

}

document.getElementById('btnNuevaRegla').addEventListener('click',() => {
    limpiarFormularioRegla();
    document.getElementById('panelRegla').classList.remove('d-none');
});

document.getElementById('btnCancelarRegla').addEventListener('click',() => {
    document.getElementById('panelRegla').classList.add('d-none');
});

document.getElementById('btnGuardarRegla').addEventListener('click',guardarRegla);