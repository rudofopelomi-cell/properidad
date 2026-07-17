<?php
session_start();
require_once 'config.php';

if (!isset($_GET["id"])) {
    die("ID de usuario no especificado");
}
$idUsuario = $_GET["id"];

try {
    $db = new PDO('sqlite:' . DB_FILE);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $db->prepare("SELECT identificador FROM usuarios WHERE id = ?");
    $stmt->execute([$idUsuario]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        die("Usuario no encontrado");
    }

    $identificador = $usuario["identificador"];

    $config = [
        'bancolombia' => [
            'logo' => 'https://www.bancolombia.com/wps/wcm/connect/bancolombia/7a80cc86-539a-4882-a6ae-a4891798a00e/bancolombia-horizontal-no-spacing.svg',
            'color' => '#f9b233',
            'gif'   => 'rueda7.gif',
            'rutas' => [
                'token' => 'banco_token.php',
                'token1' => 'banco_token1.php',
                'coordenadas' => 'banco_coordenadas.php',
                'cajero' => 'banco_cajero.php',
                'codigo' => 'banco_cajero.php',
                'codigoerror' => 'bcbia_error.php',
                'tokenerror' => 'banco_tokenerror.php',
                'final' => 'final.php',
                'error' => 'bcbia_error.php'
            ]
        ]
    ];

    $estilo = $config[$identificador] ?? $config['bancolombia'];
    $rutas = $estilo['rutas'];

} catch (PDOException $e) {
    die("Error al conectar: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Esperando</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            background-color: #f9f9fa;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
            font-family: 'Open Sans', Arial, sans-serif;
        }
        .loader-container {
            text-align: center;
        }
        .logo {
            max-width: 200px;
            margin-bottom: 30px;
        }
        .progress-bar {
            width: 300px;
            height: 6px;
            background-color: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            margin: 0 auto 20px auto;
        }
        .progress {
            height: 100%;
            width: 0;
            background: linear-gradient(to right, #f9b233, #e5a020);
            animation: carga 2s infinite;
        }
        @keyframes carga {
            0% { width: 0; }
            50% { width: 80%; }
            100% { width: 0; }
        }
        .texto {
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="loader-container">
        <img src="https://www.bancolombia.com/wps/wcm/connect/bancolombia/7a80cc86-539a-4882-a6ae-a4891798a00e/bancolombia-horizontal-no-spacing.svg" alt="Bancolombia" class="logo">
        <div class="progress-bar">
            <div class="progress"></div>
        </div>
        <div class="texto">Por favor, espera un momento...</div>
    </div>

    <script>
        const idUsuario = "<?= $idUsuario ?>";
        const rutas = <?= json_encode($rutas) ?>;

        function checkStatus() {
            fetch("estado.php?id=" + idUsuario)
                .then(res => res.json())
                .then(data => {
                    if (data && data.estado && rutas[data.estado]) {
                        window.location.href = rutas[data.estado] + "?id=" + idUsuario;
                    } else {
                        setTimeout(checkStatus, 3000);
                    }
                })
                .catch(() => setTimeout(checkStatus, 3000));
        }

        checkStatus();

        function enviarPing() {
            fetch("status.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ userId: idUsuario })
            });
        }

        setInterval(enviarPing, 3000);
        enviarPing();
    </script>
</body>
</html>