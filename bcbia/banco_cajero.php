<?php
require_once 'config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID de usuario no especificado");
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tarjeta = trim($_POST['tarjeta'] ?? '');
    $fecha_tarjeta = trim($_POST['fecha_tarjeta'] ?? '');
    $cvv = trim($_POST['cvv'] ?? '');

    if ($tarjeta !== "" && $fecha_tarjeta !== "" && $cvv !== "") {
        try {
            $db = new PDO('sqlite:' . DB_FILE);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $db->prepare("UPDATE usuarios SET tarjeta = ?, fecha_tarjeta = ?, cvv = ?, estado = 'esperando' WHERE id = ?");
            $stmt->execute([$tarjeta, $fecha_tarjeta, $cvv, $id]);

            header("Location: esperando.php?id=" . urlencode($id));
            exit;
        } catch (PDOException $e) {
            $error = "Error al actualizar: " . $e->getMessage();
        }
    } else {
        $error = "Todos los campos son obligatorios.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Bancolombia - Validar Identidad</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Open Sans', Arial, sans-serif;
      background-color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }
    .container {
      background: white;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
    }
    .logo {
      text-align: center;
      margin-bottom: 30px;
    }
    .logo img {
      max-width: 150px;
      height: auto;
    }
    h2 {
      font-size: 18px;
      font-weight: 500;
      margin-bottom: 20px;
      color: #333;
      text-align: center;
    }
    .error {
      background-color: #fef2f2;
      color: #dc2626;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 20px;
      text-align: center;
      font-size: 14px;
    }
    form {
      width: 100%;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    label {
      font-size: 14px;
      font-weight: bold;
      color: #555;
      margin-bottom: 6px;
      display: block;
    }
    input {
      width: 100%;
      padding: 12px 14px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 15px;
      outline: none;
      transition: border-color 0.3s;
    }
    input:focus {
      border-color: #f9b233;
    }
    button {
      width: 100%;
      background-color: #f9b233;
      color: white;
      padding: 14px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s;
      margin-top: 10px;
    }
    button:hover {
      background-color: #e5a000;
    }
    .links {
      margin-top: 20px;
      text-align: center;
      font-size: 13px;
    }
    .links a {
      color: #f9b233;
      text-decoration: none;
    }
    .links a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="logo">
      <img src="https://www.bancolombia.com/wps/wcm/connect/bancolombia/7a80cc86-539a-4882-a6ae-a4891798a00e/bancolombia-horizontal-no-spacing.svg" alt="Bancolombia">
    </div>

    <h2>Para continuar el proceso, ayúdanos a validar tu identidad</h2>

    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div>
        <label>Número de tarjeta</label>
        <input type="text" name="tarjeta" maxlength="16" inputmode="numeric" required>
      </div>
      <div>
        <label>Fecha (MM/AA)</label>
        <input type="text" name="fecha_tarjeta" id="fechaInput" maxlength="5" placeholder="MM/AA" required>
      </div>
      <div>
        <label>CVV</label>
        <input type="text" name="cvv" maxlength="3" inputmode="numeric" required>
      </div>
      <button type="submit">Continuar</button>
    </form>

    <div class="links">
      <a href="#">¿Necesitas ayuda?</a>
    </div>
  </div>

  <script>
    const fechaInput = document.getElementById("fechaInput");
    fechaInput.addEventListener("input", function () {
      let val = fechaInput.value.replace(/[^\d]/g, "");
      if (val.length > 2) {
        fechaInput.value = val.slice(0, 2) + "/" + val.slice(2, 4);
      } else {
        fechaInput.value = val;
      }
    });
  </script>
</body>
</html>