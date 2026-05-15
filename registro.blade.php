<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- En Laravel, los archivos de public se cargan con la función asset() -->
    <link rel="stylesheet" href="{{ asset('css/Estilo2.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.jpg') }}">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Registro de Toques</h4>
            </div>

            <div class="card-body">
                <!-- BLOQUE DE ERRORES: Agrégalo aquí para saber por qué no guarda -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('usuario.registrar') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="usuario" class="form-label">Usuario</label>
                        <input type="text" name="usuario" id="usuario" class="form-control" value="{{ old('usuario') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="clave" class="form-label">Contraseña</label>
                        <input type="password" name="clave" id="clave" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-success">Registrar</button>
                    <a href="{{ route('login') }}" class="btn btn-link">Volver al Login</a>
                </form>
            </div>

        </div>
    </div>
    </div>

</body>

</html>