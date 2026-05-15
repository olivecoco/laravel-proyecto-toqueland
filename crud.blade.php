<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toqueland — Panel Ambiental</title>

    <!-- Bootstrap y Estilos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Estilo2.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.jpg') }}">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.8rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(76, 175, 80, 0.18);
            flex-wrap: wrap;
            gap: 0.8rem;
        }

        .top-bar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: #e8f5e9;
        }

        .top-bar-brand span {
            color: #4caf50;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            background: #0f2114;
            border: 1px solid rgba(76, 175, 80, 0.2);
            border-radius: 20px;
            padding: 0.4rem 1rem;
            font-size: 13px;
            color: #a5d6a7;
        }

        .user-chip .role-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background:
                {{ Auth::check() && (int) Auth::user()->id_rol == 1 ? '#4caf50' : '#ffb74d' }}
            ;
        }

        .logout-link {
            font-size: 12px !important;
            color: rgba(229, 115, 115, 0.7) !important;
            background: none;
            border: none;
            text-decoration: underline;
            cursor: pointer;
        }

        .section-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #4a7a50;
            margin-bottom: 0.5rem;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container mt-4">

        <!-- TOP BAR -->
        <div class="top-bar">
            <div class="top-bar-brand">🌿 <span>Toqueland</span></div>

            <div style="display:flex; align-items:center; gap:0.8rem; flex-wrap:wrap;">
                @if(Auth::check())
                    <div class="user-chip">
                        <div class="role-dot"></div>
                        {{ Auth::user()->nombre_usuario }} ·
                        <strong>{{ (int) Auth::user()->id_rol == 1 ? 'Administrador' : 'Colaborador' }}</strong>
                    </div>

                    <a href="{{ route('bienvenida') }}" style="font-size:12px; color:#6a9a6f !important;">Mi perfil</a>

                    <!-- En tu panel-ambiental.blade.php -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-link"
                            style="background:none; border:none; color:green; text-decoration:underline; cursor:pointer;">
                            Cerrar sesión
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- CONTENIDO PRINCIPAL -->
        @if(Auth::check() && (int) Auth::user()->id_rol == 1)
            <!-- PANEL DE GESTIÓN (Solo Administradores) -->
            <div class="section-label">Panel de Gestión</div>

            <div class="card p-3 mb-4" style="background: #1a1a1a; border: 1px solid #2d2d2d;">
                <form action="{{ route('jardin.guardar') }}" method="POST">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-3">
                            <input type="text" name="zona" class="form-control form-control-sm" placeholder="Zona" required>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="tipo_reporte" class="form-control form-control-sm"
                                placeholder="Incidente" required>
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="responsable" class="form-control form-control-sm" placeholder="DUI"
                                required>
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="estado" class="form-control form-control-sm" placeholder="Estado"
                                required>
                        </div>
                        <div class="col-md-2">
                            {{-- BOTÓN AÑADIDO: Sin esto el admin no puede guardar --}}
                            <button type="submit" class="btn btn-success btn-sm w-100">➕ Guardar</button>
                        </div>
                    </div>
                </form>
            </div>
        @else
            <!-- VISTA COLABORADOR -->
            <div class="section-label">Vista de Reportes Ambientales</div>
            <div class="alert alert-dark border-success text-success" style="font-size:13px; background:#0f2114;">
                🌱 Tienes acceso de lectura. Contacta a un administrador para gestionar registros.
            </div>
        @endif

        <hr style="border-color: rgba(76, 175, 80, 0.2);">

        <!-- TABLA DE REGISTROS -->
        <div class="section-label">Registros en Sistema</div>
        <div class="table-responsive">
            <table class="table table-bordered bg-white shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Zona / Área</th>
                        <th>Tipo de Incidente</th>
                        <th>Responsable</th>
                        <th>Estado</th>
                        @if(Auth::check() && (int) Auth::user()->id_rol == 1)
                            <th>Acciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody id="tabla">
                    @isset($registros)
                        @foreach($registros as $fila)
                            <tr>
                                <td>{{ $fila->jardin }}</td>
                                <td>{{ $fila->ubicacion }}</td>
                                <td>{{ $fila->dui }}</td>
                                <td>{{ $fila->estado }}</td>

                                @if(Auth::check() && (int) Auth::user()->id_rol == 1)
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('jardin.editar', $fila->id) }}"
                                                class="btn btn-warning btn-sm">Editar</a>
                                            <form action="{{ route('jardin.eliminar', $fila->id) }}" method="POST"
                                                onsubmit="return confirm('¿Eliminar registro?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="text-center">No hay registros disponibles.</td>
                        </tr>
                    @endisset
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>