<?php
session_start();
if ($_SESSION['role_id'] != 1) { header("Location: ../login.php"); exit(); }

include "../../config/db.php";

// Obtener roles
$roles = $conn->query("SELECT * FROM roles");

// Obtener usuarios
$users = $conn->query("
SELECT users.id, users.username, users.email, roles.name AS role_name
FROM users
JOIN roles ON users.role_id = roles.id
ORDER BY users.id DESC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../../css/style.css">
<title>Administrar Usuarios</title>

<style>

.page-wrapper {
    max-width: 900px;
    margin: 50px auto;
    animation: fadeIn .6s ease-out;
}

.section-title {
    font-size: 1.8rem;
    margin-bottom: 16px;
    text-align: center;
    color: var(--contrast);
}

.card {
    background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01));
    border: 1px solid rgba(255,255,255,0.06);
    padding: 24px;
    border-radius: 14px;
    box-shadow: 0 8px 28px rgba(0,0,0,0.55);
    margin-bottom: 32px;
}

.user-card {
    background: rgba(255,255,255,0.02);
    padding: 18px;
    border-radius: 12px;
    border-left: 4px solid rgba(255,255,255,0.1);
    margin-bottom: 16px;
    transition: transform .15s ease, background .15s ease;
}

.user-card:hover {
    transform: translateY(-3px);
    background: rgba(255,255,255,0.04);
}

.user-header {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--contrast);
}

.user-meta {
    color: var(--muted);
    font-size: 0.9rem;
    margin-top: 4px;
}

.button-row {
    margin-top: 14px;
}

button {
    margin-right: 8px;
}

.delete-btn {
    background: #ef4444;
}
.delete-btn:hover {
    background: #dc2626;
}

@keyframes fadeIn {
    0% {opacity: 0; transform: translateY(12px);}
    100% {opacity: 1; transform: translateY(0);}
}

</style>

</head>
<body>

<div class="page-wrapper">

    <h1 class="section-title">Administración de Usuarios</h1>

    <!-- Crear nuevo usuario -->
    <div class="card">
        <h2 style="margin-bottom: 16px;">Crear Usuario</h2>

        <form method="POST" action="../../controllers/admin_create_user.php">
            
            <label>Nombre de Usuario:</label>
            <input type="text" name="username" placeholder="Ej: juanperez" required>

            <label>Correo:</label>
            <input type="email" name="email" placeholder="correo@ejemplo.com" required>

            <label>Contraseña:</label>
            <input type="password" name="password" placeholder="••••••••" required>

            <label>Rol:</label>
            <select name="role_id" required>
                <?php while($r = $roles->fetch_assoc()): ?>
                <option value="<?= $r['id'] ?>"><?= $r['name'] ?></option>
                <?php endwhile; ?>
            </select>

            <button type="submit" style="margin-top: 12px; width:100%;">Crear Usuario</button>
        </form>

    </div>

    <!-- Lista de usuarios -->
    <div class="card">
        <h2 style="margin-bottom: 20px;">Usuarios Existentes</h2>

        <?php while($u = $users->fetch_assoc()): ?>
        <div class="user-card">
            <div class="user-header"><?= $u['username'] ?></div>
            <div class="user-meta">Correo: <?= $u['email'] ?></div>
            <div class="user-meta">Rol: <?= $u['role_name'] ?></div>

            <div class="button-row">
                <a href="edit_user.php?id=<?= $u['id'] ?>">
                    <button>Editar</button>
                </a>

                <a href="../../controllers/admin_delete_user.php?id=<?= $u['id'] ?>"
                    onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">
                    <button class="delete-btn">Eliminar</button>
                </a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <div style="text-align:center; margin-top:20px;">
        <a href="dashboard.php"><button>Volver al Panel</button></a>
    </div>

</div>

</body>
</html>
