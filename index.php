<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestion de Usuarios</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            --card-border-radius: 16px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f6f9;
            color: #2b2f32;
        }

        .navbar-custom {
            background: var(--primary-gradient);
            box-shadow: 0 4px 20px rgba(13, 110, 253, 0.15);
        }

        .custom-card {
            border: none;
            border-radius: var(--card-border-radius);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .card-header-custom {
            border-top-left-radius: var(--card-border-radius) !important;
            border-top-right-radius: var(--card-border-radius) !important;
            border-bottom: none;
            padding: 1.25rem 1.5rem;
        }

        .form-control-custom {
            border-radius: 10px;
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            border: 1px solid #e2e8f0;
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.1rem;
        }

        .btn-gradient {
            background: var(--primary-gradient);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.25);
        }

        .table-custom thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-custom tbody td {
            padding: 1rem 1.25rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .btn-action {
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.35rem 0.65rem;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .badge-id {
            background-color: #e0e7ff;
            color: #4338ca;
            font-weight: 700;
            padding: 0.35em 0.65em;
            border-radius: 6px;
        }

        .toast-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1060;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-5">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <i class="bi bi-cpu-fill fs-4"></i>
                <span class="fw-bold fs-5">Sistema de Registro</span>
            </a>
            <span class="navbar-text text-white-50 fs-6 d-none d-sm-inline">
                <i class="bi bi-database-check me-1"></i> Panel de Administracion
            </span>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="container mb-5">
        
        <div id="alertaContainer" class="toast-notification"></div>

        <div class="row g-4">
            
            <!-- Columna Izquierda: Formulario de Registro -->
            <div class="col-lg-4">
                <div class="card custom-card">
                    <div class="card-header bg-white card-header-custom pt-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary text-white p-2 rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i class="bi bi-person-plus-fill fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Nuevo Registro</h5>
                                <small class="text-muted">Ingresa los datos del usuario</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form id="formRegistro">
                            
                            <div class="mb-3">
                                <label for="nombre" class="form-label fw-semibold text-secondary small">Nombre Completo</label>
                                <div class="input-icon-wrapper">
                                    <input type="text" class="form-control form-control-custom" id="nombre" placeholder="Ej. Juan Perez" required>
                                    <i class="bi bi-person"></i>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold text-secondary small">Correo Electronico</label>
                                <div class="input-icon-wrapper">
                                    <input type="email" class="form-control form-control-custom" id="email" placeholder="ejemplo@correo.com" required>
                                    <i class="bi bi-envelope"></i>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="telefono" class="form-label fw-semibold text-secondary small">Numero Telefonico</label>
                                <div class="input-icon-wrapper">
                                    <input type="tel" class="form-control form-control-custom" id="telefono" placeholder="Ej. 9331234567" required>
                                    <i class="bi bi-telephone"></i>
                                </div>
                            </div>

                            <button type="submit" id="btnGuardar" class="btn btn-primary btn-gradient w-100 d-flex justify-content-center align-items-center gap-2">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Guardar Registro</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Tabla de Usuarios -->
            <div class="col-lg-8">
                <div class="card custom-card">
                    <div class="card-header bg-white card-header-custom pt-4 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-dark text-white p-2 rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i class="bi bi-people-fill fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Usuarios Registrados</h5>
                                <small class="text-muted">Lista activa en la base de datos</small>
                            </div>
                        </div>
                        <button class="btn btn-outline-secondary btn-action" onclick="cargarUsuarios()">
                            <i class="bi bi-arrow-clockwise"></i> Actualizar
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                                <thead>
                                    <tr>
                                        <th class="text-center">ID</th>
                                        <th>Usuario / Correo</th>
                                        <th>Telefono</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaUsuarios">
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Cargando informacion...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal para Editar Usuario -->
    <div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 16px;">
                <div class="modal-header bg-primary text-white" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Editar Usuario</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="formEditar">
                        <input type="hidden" id="edit_id">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small">Nombre Completo</label>
                            <input type="text" class="form-control" id="edit_nombre" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small">Correo Electronico</label>
                            <input type="email" class="form-control" id="edit_email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small">Telefono</label>
                            <input type="tel" class="form-control" id="edit_telefono" required>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" id="btnActualizar" class="btn btn-primary fw-semibold">Guardar Cambios</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script de Bootstrap 5 Bundle (Importante para Modales) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let modalEditarBootstrap = null;

        document.addEventListener('DOMContentLoaded', function() {
            modalEditarBootstrap = new bootstrap.Modal(document.getElementById('modalEditar'));
            cargarUsuarios();
        });

        function mostrarAlerta(mensaje, esExito) {
            const container = document.getElementById('alertaContainer');
            const alertId = 'alert-' + Date.now();
            const bgClass = esExito ? 'text-bg-success' : 'text-bg-danger';
            const icon = esExito ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';

            const toastHTML = `
                <div id="${alertId}" class="toast align-items-center ${bgClass} border-0 show mb-2 shadow" role="alert">
                    <div class="d-flex">
                        <div class="toast-body d-flex align-items-center gap-2 fs-6">
                            <i class="bi ${icon} fs-5"></i>
                            <span>${mensaje}</span>
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" onclick="document.getElementById('${alertId}').remove()"></button>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', toastHTML);

            setTimeout(() => {
                const el = document.getElementById(alertId);
                if (el) el.remove();
            }, 4500);
        }

        // Registrar Usuario
        document.getElementById('formRegistro').addEventListener('submit', function(e) {
            e.preventDefault();

            const btn = document.getElementById('btnGuardar');
            btn.disabled = true;

            const datos = {
                nombre: document.getElementById('nombre').value.trim(),
                email: document.getElementById('email').value.trim(),
                telefono: document.getElementById('telefono').value.trim()
            };

            fetch('/guardar.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(datos)
            })
            .then(res => res.json())
            .then(data => {
                mostrarAlerta(data.message, data.success);
                if (data.success) {
                    document.getElementById('formRegistro').reset();
                    cargarUsuarios();
                }
            })
            .catch(() => mostrarAlerta('Error al procesar el registro.', false))
            .finally(() => { btn.disabled = false; });
        });

        // Cargar Usuarios
        function cargarUsuarios() {
            const tbody = document.getElementById('tablaUsuarios');
            
            fetch('/listar.php')
                .then(res => res.json())
                .then(data => {
                    tbody.innerHTML = '';
                    if (Array.isArray(data) && data.length > 0) {
                        data.forEach(user => {
                            // Sanitizar comillas para evitar errores en inline JS
                            const uNombre = user.nombre.replace(/'/g, "\\'");
                            const uEmail = user.email.replace(/'/g, "\\'");
                            const uTel = user.telefono.replace(/'/g, "\\'");

                            tbody.innerHTML += `
                                <tr>
                                    <td class="text-center"><span class="badge-id">#${user.id}</span></td>
                                    <td>
                                        <div class="fw-bold text-dark">${user.nombre}</div>
                                        <div class="text-muted small"><i class="bi bi-envelope me-1"></i>${user.email}</div>
                                    </td>
                                    <td>
                                        <span class="text-secondary small"><i class="bi bi-telephone me-1"></i>${user.telefono}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <button id="btn-mail-${user.id}" class="btn btn-outline-primary btn-action" onclick="enviarCorreo(${user.id})" title="Reenviar Correo">
                                                <i class="bi bi-send-fill"></i> Correo
                                            </button>
                                            <button class="btn btn-outline-warning btn-action text-dark" onclick="abrirModalEditar(${user.id}, '${uNombre}', '${uEmail}', '${uTel}')" title="Editar Usuario">
                                                <i class="bi bi-pencil-fill"></i> Editar
                                            </button>
                                            <button id="btn-del-${user.id}" class="btn btn-outline-danger btn-action" onclick="eliminarUsuario(${user.id})" title="Eliminar Usuario">
                                                <i class="bi bi-trash3-fill"></i> Borrar
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        tbody.innerHTML = `<tr><td colspan="4" class="text-center py-5 text-muted">No hay usuarios registrados actualmente.</td></tr>`;
                    }
                })
                .catch(() => {
                    tbody.innerHTML = `<tr><td colspan="4" class="text-center py-4 text-danger">Error al conectar con el servidor.</td></tr>`;
                });
        }

        // Abrir Modal de Edición
        function abrirModalEditar(id, nombre, email, telefono) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nombre').value = nombre;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_telefono').value = telefono;
            modalEditarBootstrap.show();
        }

        // Guardar Edición
        document.getElementById('formEditar').addEventListener('submit', function(e) {
            e.preventDefault();

            const btn = document.getElementById('btnActualizar');
            btn.disabled = true;

            const datos = {
                id: document.getElementById('edit_id').value,
                nombre: document.getElementById('edit_nombre').value.trim(),
                email: document.getElementById('edit_email').value.trim(),
                telefono: document.getElementById('edit_telefono').value.trim()
            };

            fetch('/editar.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(datos)
            })
            .then(res => res.json())
            .then(data => {
                mostrarAlerta(data.message, data.success);
                if (data.success) {
                    modalEditarBootstrap.hide();
                    cargarUsuarios();
                }
            })
            .catch(() => mostrarAlerta('Error al actualizar el registro.', false))
            .finally(() => { btn.disabled = false; });
        });

        // Reenviar Correo
        function enviarCorreo(id) {
            const btn = document.getElementById(`btn-mail-${id}`);
            const originalContent = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = `<span class="spinner-border spinner-border-sm"></span> Enviando...`;
            }

            fetch('/reenviar_correo.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
            .then(res => res.json())
            .then(data => {
                mostrarAlerta(data.message, data.success);
            })
            .catch(() => mostrarAlerta('Error al reenviar el correo.', false))
            .finally(() => {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalContent;
                }
            });
        }

        // Eliminar Usuario
        function eliminarUsuario(id) {
            if (!confirm('¿Estás seguro de que deseas eliminar este usuario?')) return;

            fetch('/eliminar.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
            .then(res => res.json())
            .then(data => {
                mostrarAlerta(data.message, data.success);
                if (data.success) cargarUsuarios();
            })
            .catch(() => mostrarAlerta('Error al borrar el registro.', false));
        }
    </script>
</body>
</html>
