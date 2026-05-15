<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Toqueland — Editar Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Esto buscará el archivo en public/css/app.css -->
<link rel="stylesheet" href="{{ asset('css/Estilo2.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.jpg') }}">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width:600px;">
    <div class="mb-3">
        <a href="{{ route('jardin.index') }}" class="btn btn-sm btn-outline-secondary">← Volver al Panel</a>
    </div>

    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">✏️ Editar Registro Ambiental</h4>
        </div>
        <div class="card-body">
            <!-- Usamos el método PUT para actualizar en Laravel -->
            <form action="{{ route('jardin.actualizar', $registro->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Zona / Área</label>
                    <input type="text" name="jardin" class="form-control" value="{{ $registro->jardin }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tipo de Incidente</label>
                    <input type="text" name="ubicacion" class="form-control" value="{{ $registro->ubicacion }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Responsable (DUI)</label>
                    <input type="text" name="dui" class="form-control" value="{{ $registro->dui }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="Pendiente" {{ $registro->estado == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="En Proceso" {{ $registro->estado == 'En Proceso' ? 'selected' : '' }}>En Proceso</option>
                        <option value="Resuelto" {{ $registro->estado == 'Resuelto' ? 'selected' : '' }}>Resuelto</option>
                    </select>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Guardar Cambios</button>
                    <a href="{{ route('jardin.index') }}" class="btn btn-danger">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>