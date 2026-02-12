<?php
include("db.php");
session_start();

$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = $_POST['usuario'] ?? '';
    $p = $_POST['password'] ?? '';

    $sql = "SELECT password FROM usuarios WHERE usuario = '$u'";
    $resultado = mysqli_query($conexion, $sql);

    if ($fila = mysqli_fetch_assoc($resultado)) {
        if (password_verify($p, $fila['password'])) {
            $_SESSION['usuario_logueado'] = $u;
            header("Location: inicio.php");
            exit();
        } else {
            $error_msg = "Contraseña incorrecta";
        }
    } else {
        $error_msg = "El usuario no existe";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema</title>
    <style>
        /* Fondo con degradado animado */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Contenedor con efecto cristal */
        .glass-card {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 40px;
            width: 100%;
            max-width: 380px;
            text-align: center;
            color: white;
        }

        h2 { margin-bottom: 30px; font-weight: 300; letter-spacing: 2px; }

        .input-group { margin-bottom: 20px; text-align: left; }

        input {
            width: 100%;
            padding: 12px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }

        input::placeholder { color: rgba(255, 255, 255, 0.7); }

        input:focus { background: rgba(255, 255, 255, 0.2); box-shadow: 0 0 10px rgba(255,255,255,0.2); }

        .btn-submit {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #ffffff;
            color: #e73c7e;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .error-tag {
            background: rgba(255, 0, 0, 0.3);
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .footer-link { margin-top: 25px; font-size: 14px; }
        .footer-link a { color: white; text-decoration: none; font-weight: bold; }
        .footer-link a:hover { text-underline-offset: 4px; text-decoration: underline; }
    </style>
</head>
<body>

<div class="glass-card">
    <h2>LOGIN</h2>

    <?php if ($error_msg): ?>
        <div class="error-tag"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <input type="text" name="usuario" placeholder="Usuario" required autofocus>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Contraseña" required>
        </div>
        <button type="submit" class="btn-submit">ENTRAR</button>
    </form>

    <div class="footer-link">
        ¿Eres nuevo? <a href="registro.php">Crea una cuenta</a>
    </div>
</div>

</body>
</html>
