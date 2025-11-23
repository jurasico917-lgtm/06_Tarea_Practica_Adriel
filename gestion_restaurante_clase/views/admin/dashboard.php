<?php
session_start();
if ($_SESSION['role_id'] != 1) { header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../../css/style.css">
<title>Panel de Administración</title>

<style>
    /* Contenedor principal */
    .admin-wrapper {
        max-width: 900px;
        margin: 60px auto;
        padding: 20px;
        animation: fadeIn 0.6s ease-out;
    }

    .admin-title {
        font-size: 2rem;
        margin-bottom: 25px;
        color: var(--contrast);
        text-align: center;
        letter-spacing: .6px;
    }

    .admin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 24px;
        margin-top: 20px;
    }

    /* Tarjetas */
    .admin-card {
        background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01));
        border: 1px solid rgba(255,255,255,0.06);
        padding: 24px;
        border-radius: 14px;
        box-shadow: 0 8px 28px rgba(0,0,0,0.55);
        cursor: pointer;
        transition: transform .2s ease, box-shadow .2s ease;
        text-decoration: none;
        color: var(--text);
        display: block;
    }

    .admin-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 36px rgba(0,0,0,0.7);
    }

    .admin-card h3 {
        font-size: 1.3rem;
        margin-bottom: 10px;
        color: var(--contrast);
    }

    .admin-card p {
        font-size: 0.95rem;
        color: var(--muted);
    }

    /* Iconos minimalistas */
    .icon {
        font-size: 34px;
        margin-bottom: 12px;
        opacity: .9;
    }

    /* Botón inferior */
    .logout-button {
        margin-top: 40px;
        display: flex;
        justify-content: center;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(10px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>

</head>
<body>

<div class="admin-wrapper">

    <h1 class="admin-title">Panel del Administrador</h1>

    <div class="admin-grid">

        <a href="menu.php" class="admin-card">
            <div class="icon">📋</div>
            <h3>Gestionar Menú</h3>
            <p>Crear, editar o eliminar platos del restaurante.</p>
        </a>

        <a href="manage_users.php" class="admin-card">
            <div class="icon">👥</div>
            <h3>Administrar Usuarios</h3>
            <p>Crear, editar y eliminar cuentas de administradores, chefs, camareros y clientes.</p>
        </a>

    </div>

    <div class="logout-button">
        <a href="../../logout.php"><button>Cerrar sesión</button></a>
    </div>

</div>

</body>
</html>
