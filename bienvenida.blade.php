<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: index.html");
    exit();
}

$usuario = $_SESSION['usuario'];
$rol_id = $_SESSION['rol'];

// Definir nombre y datos del rol
if ($rol_id == 1) {
    $rol_nombre = "Administrador";
    $rol_clase = "role-admin";
    $rol_emoji = "🛡️";
    $permisos = "Acceso total: puede registrar, editar y eliminar reportes ambientales.";
    $eco_tip = "Como administrador, tienes la responsabilidad de mantener la base de datos ambiental actualizada y precisa.";
} else {
    $rol_nombre = "Colaborador";
    $rol_clase = "role-user";
    $rol_emoji = "🌱";
    $permisos = "Acceso de consulta: puedes visualizar los reportes ambientales registrados.";
    $eco_tip = "Cada dato que consultas contribuye a la conciencia ambiental de nuestra comunidad.";
}

// Fecha y hora de acceso
$fecha_acceso = date("d/m/Y H:i");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>ToqueLand — Bienvenido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.jpg') }}">

    <!-- Esto buscará el archivo en public/css/app.css -->
    <link rel="stylesheet" href="{{ asset('css/Estilo2.css') }}">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .welcome-wrap {
            width: 100%;
            max-width: 560px;
            padding: 1rem;
        }

        .site-brand {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .site-brand .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: #a5d6a7;
            letter-spacing: 0.04em;
        }

        .site-brand .logo-sub {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #4a7a50;
            margin-top: 2px;
        }

        .welcome-tag {
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #4caf50;
            margin-bottom: 0.3rem;
            opacity: 0.8;
        }

        .permissions-block {
            background: #0d1c11;
            border: 1px solid rgba(76, 175, 80, 0.15);
            border-radius: 10px;
            padding: 1rem 1.2rem;
            margin-top: 1rem;
            font-size: 13px;
            color: #a5d6a7;
            line-height: 1.6;
        }

        .permissions-block .perm-title {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #4a7a50;
            margin-bottom: 0.4rem;
        }

        .divider-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(76, 175, 80, 0.25), transparent);
            margin: 1.5rem 0;
        }
    </style>
</head>

<body class="bg-light">

    <div class="welcome-wrap">

        <div class="site-brand">
            <div class="logo-text">🌿 ToqueLand</div>
            <div class="logo-sub">Plataforma de Gestión Ambiental</div>
        </div>

        <div class="profile-card">

            <div class="welcome-tag">Inicio de sesión exitoso</div>

            <div class="profile-avatar"><?= $rol_emoji ?></div>

            <div class="profile-name"><?= htmlspecialchars($usuario) ?></div>

            <div style="text-align:center;">
                <span class="profile-role-badge <?= $rol_clase ?>">
                    <?= $rol_nombre ?>
                </span>
            </div>

            <div class="divider-line"></div>

            <div class="profile-info-grid">
                <div class="info-item">
                    <div class="info-label">Usuario</div>
                    <div class="info-value">@<?= htmlspecialchars($usuario) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Rol en el sistema</div>
                    <div class="info-value"><?= $rol_nombre ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">ID de Rol</div>
                    <div class="info-value">#<?= $rol_id ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Último acceso</div>
                    <div class="info-value" style="font-size:13px;"><?= $fecha_acceso ?></div>
                </div>
            </div>

            <div class="permissions-block">
                <div class="perm-title">Permisos</div>
                <?= $permisos ?>
            </div>

            <div class="eco-tip">
                💡 <?= $eco_tip ?>
            </div>

            <a href="{{ route('jardin.index') }}" class="btn-go-dashboard">
                Ir al Panel Ambiental →
            </a>

        </div>

    </div>

</body>

</html>