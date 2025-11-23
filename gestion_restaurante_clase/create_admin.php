<?php

include "config/db.php";

$username = "admin123";
$email = "admin@admin.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role_id = 1;

$check = $conn->query("SELECT * FROM users WHERE email='$email'");
if ($check->num_rows > 0) {
    echo "El usuario administrador ya existe.";
    exit();
}

$sql = "INSERT INTO users (username, email, password, role_id)
VALUES ('$username', '$email', '$password', '$role_id')";

if ($conn->query($sql)) {
    echo "✅ Administrador creado correctamente.<br>";
    echo "Usuario: admin<br>";
    echo "Contraseña: admin123<br>";
    echo "<br><strong>IMPORTANTE:</strong> Elimina este archivo por seguridad.";
} else {
    echo "Error al crear administrador: " . $conn->error;
}
?>
