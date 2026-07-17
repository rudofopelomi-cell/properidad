<?php
// Página de error para bcbia
$mensaje = $_GET['mensaje'] ?? 'Ha ocurrido un error en el proceso.';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - Bancolombia</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f8fafd;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background-color: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            max-width: 400px;
            width: 90%;
            text-align: center;
        }

        .error-icon {
            color: #dc3545;
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        h2 {
            color: #111;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        p {
            color: #555;
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: background-color 0.2s;
        }

        .btn:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-icon">⚠️</div>
        <h2>Error en el proceso</h2>
        <p><?= htmlspecialchars($mensaje) ?></p>
        <a href="login.php" class="btn">Volver al inicio</a>
    </div>
</body>
</html>