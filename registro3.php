<?php
// 1. CONFIGURACIÓN DE CONEXIÓN
include("db.php");

$error_msg = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $n = $_POST['nombre'] ?? '';
    $a = $_POST['apellidos'] ?? '';
    $e = $_POST['email'] ?? '';
    $u = $_POST['usuario'] ?? '';
    $p = $_POST['password'] ?? '';

    // Validar contraseña en el servidor (8 carac, Mayús, Minús, Guion)
    $mayus = preg_match('/[A-Z]/', $p);
    $minus = preg_match('/[a-z]/', $p);
    $guion = strpos($p, '-') !== false;
    $largo = strlen($p) >= 8;

    if (!$mayus || !$minus || !$guion || !$largo) {
        $error_msg = "La contraseña no cumple los requisitos (8 carac, A, a, -).";
    } else {
        $p_hash = password_hash($p, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre, apellidos, email, usuario, password) VALUES ('$n', '$a', '$e', '$u', '$p_hash')";

        if (mysqli_query($conexion, $sql)) {
            $success_msg = "¡Registro exitoso! Ya puedes iniciar sesión.";
        } else {
            $error_msg = (mysqli_errno($conexion) == 1062) ? "El usuario ya existe." : "Error: " . mysqli_error($conexion);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .register-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
        }
        h2 { color: #1c1e21; text-align: center; margin-bottom: 20px; }
        
        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #dddfe2;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 15px;
        }

        /* Validación visual: rojo si es inválido, verde si es válido */
        input:focus:invalid { border: 2px solid #fa3e3e; outline: none; }
        input:focus:valid { border: 2px solid #42b72a; outline: none; }

        .btn-register {
            width: 100%;
            padding: 12px;
            background-color: #42b72a;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
        }
        .btn-register:hover { background-color: #36a420; }

        .alert { padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; text-align: center; }
        .alert-error { background: #ffebe8; border: 1px solid #dd3c10; color: #d03110; }
        .alert-success { background: #e7f3ff; border: 1px solid #1877f2; color: #1877f2; }
        
        .info-text { font-size: 12px; color: #606770; margin-top: -5px; margin-bottom: 10px; }
        .footer-links { text-align: center; margin-top: 20px; font-size: 14px; }
        .footer-links a { color: #1877f2; text-decoration: none; }
    </style>
</head>
<body>

<div class="register-container">
    <h2>Crear Cuenta</h2>

    <?php if ($error_msg): ?>
        <div class="alert alert-error"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <?php if ($success_msg): ?>
        <div class="alert alert-success"><?php echo $success_msg; ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="apellidos" placeholder="Apellidos" required>
        
        <input type="email" name="email" placeholder="Correo electrónico (@)" required 
               title="Introduce un correo válido con @">
        
        <input type="text" name="usuario" placeholder="Nombre de usuario" required>
        
        <input type="password" name="password" placeholder="Contraseña segura" required
               pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[-]).{8,}"
               title="Debe tener 8+ caracteres, una Mayúscula, una Minúscula y un guion (-)">
        <p class="info-text">Requisitos: 8+ caracteres, A, a y un guion (-)</p>
        
        <button type="submit" class="btn-register">Registrarme</button>
    </form>

    <div class="footer-links">
        ¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>
    </div>
</div>

</body>
</html>
