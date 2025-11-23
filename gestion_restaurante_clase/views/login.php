<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/style.css">
    <title>Iniciar Sesión</title>

    <style>
        /* Estilo extra solo para esta página */
        .login-wrapper {
            max-width: 420px;
            margin: 90px auto;
            padding: 32px;
            background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01));
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            animation: fadeIn 0.7s ease forwards;
        }

        .login-title {
            font-size: 1.7rem;
            color: var(--contrast);
            text-align: center;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        }

        .login-input {
            margin-bottom: 16px;
        }

        .error-box {
            background: rgba(255, 50, 50, 0.18);
            border-left: 4px solid #ff4d4d;
            padding: 10px 12px;
            border-radius: 6px;
            color: #ffb3b3;
            margin-top: 16px;
            font-size: 0.92rem;
        }

        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0px); }
        }
    </style>

</head>
<body>

<div class="login-wrapper">

    <h2 class="login-title">Bienvenido</h2>
    <p class="text-muted" style="text-align:center; margin-bottom:22px;">
        Ingresa tus datos para continuar.
    </p>

    <form action="../controllers/auth.php" method="POST">

        <div class="login-input">
            <label for="email">Correo:</label>
            <input type="email" id="email" name="email" placeholder="ejemplo@correo.com" required>
        </div>

        <div class="login-input">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit" style="width:100%; margin-top:10px;">Entrar</button>
    </form>

    <?php if(isset($_SESSION["error"])): ?>
        <div class="error-box">
            <?= $_SESSION["error"]; unset($_SESSION["error"]); ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
