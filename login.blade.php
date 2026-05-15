<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToqueLand — Acceso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.jpg') }}">

    <style>
        .leaf-deco {
            position: fixed;
            pointer-events: none;
            opacity: 0.06;
            font-size: 120px;
            user-select: none;
        }
        .leaf-deco.tl { top: 5%; left: 2%; }
        .leaf-deco.br { bottom: 5%; right: 2%; font-size: 90px; }

        .card { border: none; border-radius: 15px; overflow: hidden; }
        
        .card-header {
            background-color: #2e7d32 !important;
            color: white;
            border-bottom: none;
        }

        .eco-brand {
            text-align: center;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #a5d6a7;
            opacity: 0.9;
        }

        .form-label { font-weight: 500; color: #444; margin-top: 1rem; }

        .remember-box {
            display: flex;
            align-items: center;
            margin-top: 15px;
            cursor: pointer;
            user-select: none;
        }
        .remember-box input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: #2e7d32;
        }
        .remember-text { margin-left: 10px; font-size: 13px; color: #555; }

        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 12px;
            color: #666;
        }
        .login-footer strong { color: #2e7d32; }
    </style>
</head>

<body class="bg-light">

    <div class="leaf-deco tl">🌿</div>
    <div class="leaf-deco br">🍃</div>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="w-100" style="max-width: 420px;">
            
            <div class="card shadow-lg">
                <div class="card-header p-4">
                    <div class="eco-brand">Sistema Ambiental</div>
                    <h3 class="text-center mb-0 mt-1">Toqueland</h3>
                </div>

                <div class="card-body p-4">
                    <!-- Formulario apuntando a la ruta POST -->
                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf

                        <!-- Mostrar errores globales (Credenciales incorrectas o Bloqueo) -->
                        @if($errors->any())
                            <div class="alert alert-danger py-2" style="font-size: 13px;">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div>
                            <label class="form-label">Usuario</label>
                            <input type="text" name="usuario" 
                                   class="form-control @error('usuario') is-invalid @enderror" 
                                   placeholder="Tu nombre de usuario" 
                                   value="{{ old('usuario') }}" required autofocus>
                        </div>

                        <div>
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="clave" 
                                   class="form-control @error('usuario') is-invalid @enderror" 
                                   placeholder="••••••••" required>
                        </div>

                        <label class="remember-box">
                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span class="remember-text">Recordarme por 30 días</span>
                        </label>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success w-100 py-2 fw-bold">
                                INGRESAR
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ route('registro') }}" class="text-decoration-none"
                                style="font-size: 13px; color: #2e7d32; font-weight: 500;">
                                ¿No tienes cuenta? Regístrate aquí
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="login-footer">
                <strong>ToqueLand</strong> · Plataforma de Gestión Ambiental &copy; {{ date('Y') }}
            </div>
            
        </div>
    </div>

</body>
</html>