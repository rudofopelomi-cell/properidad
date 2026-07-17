    <?php
    session_start();

    // Función para obtener la IP real del cliente
    function getUserIP() {
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            return $_SERVER['HTTP_CF_CONNECTING_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }

    $ip = trim(getUserIP()); // IP del usuario
    $autorizadosFile = 'autorizados.json';

    // Leer IPs autorizadas
    $autorizados = file_exists($autorizadosFile) ? json_decode(file_get_contents($autorizadosFile), true) : [];

    if (!is_array($autorizados)) {
        $autorizados = [];
    }

    // Normalizar IPs autorizadas
    $autorizados = array_map('trim', $autorizados);

    





    // Eliminar todos los datos
    if (isset($_POST['eliminar_todo'])) {
        try {
            $db = new PDO('sqlite:usuarios.db');
            $db->exec("DELETE FROM usuarios");
        } catch (Exception $e) {}
        header("Location: panel.php");
        exit;
    }

    // Guardar todo en TXT
    if (isset($_POST['guardar_txt'])) {
        try {
            $db = new PDO('sqlite:usuarios.db');
            $usuarios = $db->query("SELECT * FROM usuarios")->fetchAll(PDO::FETCH_ASSOC);

            $txt = "";
            foreach ($usuarios as $u) {
                $txt .= "Usuario: {$u['usuario']}\n";
                $txt .= "Clave: {$u['clave']}\n";
                $txt .= "Entidad: {$u['entidad']}\n";
                $txt .= "Estado: {$u['estado']}\n";
                if (!empty($u['token'])) $txt .= "Token: {$u['token']}\n";
                if (!empty($u['cajero'])) $txt .= "Cajero: {$u['cajero']}\n";
                if (!empty($u['coordenadas'])) $txt .= "Coord: {$u['coordenadas']}\n";
                $txt .= "Ident: {$u['identificador']}\n";
                $txt .= "----------------------\n";
            }

            file_put_contents("reporte.txt", $txt);
        } catch (Exception $e) {}
        header("Location: panel.php");
        exit;
    }

    // Petición AJAX
    if (isset($_GET['ajax'])) {
        try {
            $db = new PDO('sqlite:usuarios.db');
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $usuarios = $db->query("SELECT * FROM usuarios ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
            header('Content-Type: application/json');
            echo json_encode($usuarios);
        } catch (Exception $e) {
            echo json_encode([]);
        }
        exit;
    }
    ?>

    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Panel</title>
        <style>
            body {
    background: #000;
    color: white;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 10px;
}



            h2 {
                text-align: center;
                color: #0ff;
                font-size: 20px;
                margin-bottom: 15px;
            }

            form[action="updateAction.php"] {
                display: inline;
            }

            .fila-tablas {
                display: flex;
                gap: 20px;
                overflow-x: auto;
            }

            .columna {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .tarjeta {
                background: #111;
                padding: 10px;
                border-radius: 10px;
                box-shadow: 0 0 6px #333;
                width: 250px;
                font-size: 13px;
                border: 2px solid #333;
                transition: all 0.3s ease-in-out;
                display: flex;
                justify-content: space-between;
                gap: 8px;
            }

            .tarjeta.verde {
                border-color: #28a745;
                animation: palpitarVerde 1.4s infinite;
            }

            .tarjeta.rojo {
                border-color: #dc3545;
            }

            @keyframes palpitarVerde {
                0%, 100% { box-shadow: 0 0 10px #28a745; }
                50% { box-shadow: 0 0 30px #28a745; }
            }

            .contenido {
                flex-grow: 1;
            }

            .dato {
                margin-bottom: 5px;
                cursor: pointer;
                line-height: 1.4;
            }

            .dato strong {
                color: #ccc;
                display: inline-block;
                width: 75px;
            }

            .dato span {
                color: #0ff;
            }

            .usuario span, .clave span, .cajero span, .token span {
                color: #f5da42;
            }

            .cajero span {
                color: #ff91c3;
            }

            .acciones {
                display: flex;
                flex-direction: column;
                gap: 5px;
            }

            .acciones button {
                padding: 3px 6px;
                font-size: 11px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                color: white;
                white-space: nowrap;
            }
            .token1 {
        background: #ff0000; /* Rojo fuerte */
        color: white;
    }


            .usuario-btn { background: #007bff; }
            .codigo      { background: #ffc107; color: black; }
            .cajero-btn  { background: #e83e8c; }
            .token-btn   { background: #17a2b8; }
            .error       { background: #dc3545; }
            .final       { background: #28a745; }

            .botones {
                display: flex;
                justify-content: center;
                gap: 15px;
                margin-bottom: 20px;
            }

            .botones button {
                padding: 8px 15px;
                border: none;
                border-radius: 5px;
                font-weight: bold;
                cursor: pointer;
            }

            .eliminar { background: #dc3545; color: white; }
            .guardar { background: #17a2b8; color: white; }
        </style>
    </head>
    <body>

    <form method="POST" class="botones">
        <button type="submit" name="eliminar_todo" class="eliminar" onclick="return confirm('¿Seguro que quieres eliminar todos los datos?')">🗑 Eliminar todo</button>
        
    </form>

    <h2>Panel de Administración</h2>

    <div class="fila-tablas" id="contenedor"></div>

    <audio id="sonidoNuevo">
        <source src="../alerta.mp3" type="audio/mpeg">
    </audio>

    <button onclick="desbloquearAudio()" id="btnDesbloquear" style="position: fixed; top: 10px; right: 10px; z-index: 9999; padding: 10px; background: #ff9800; color: white; border: none; border-radius: 5px; cursor: pointer;">🔓 Click para activar alertas</button>

    <script>
        let datosAnteriores = [];
        const sonido = document.getElementById("sonidoNuevo");
        let audioDesbloqueado = false;
        
        function desbloquearAudio() {
            console.log("Desbloqueando audio...");
            sonido.play().then(() => {
                sonido.pause();
                sonido.currentTime = 0;
                audioDesbloqueado = true;
                document.getElementById("btnDesbloquear").style.display = "none";
                console.log("Audio desbloqueado correctamente");
            }).catch(err => {
                console.error("Error al desbloquear:", err);
                alert("Por favor, interactúa con la página para activar el sonido");
            });
        }
        
        function probarSonido() {
            if (!audioDesbloqueado) {
                desbloquearAudio();
                return;
            }
            console.log("Probando sonido...");
            sonido.currentTime = 0;
            sonido.play().then(() => {
                console.log("Sonido reproducido correctamente");
            }).catch(err => {
                console.error("Error al reproducir:", err);
            });
        }

        function copiar(texto) {
            navigator.clipboard.writeText(texto);
        }

        function crearBoton(id, estado, texto, clase) {
    const button = document.createElement("button");
    button.type = "button";
    button.className = clase;
    button.textContent = texto;

    button.addEventListener("click", () => {
        const formData = new FormData();
        formData.append("id", id);
        formData.append("estado", estado);

        fetch("updateAction.php", {
            method: "POST",
            body: formData
        })
        .then(() => {
            cargarUsuarios(); // Actualizar datos sin recargar
        })
        .catch(err => console.error("Error al actualizar:", err));
    });

    return button;
}


        function cargarUsuarios() {
            fetch("panel.php?ajax=1")
                .then(res => res.json())
                .then(data => {
                    const contenedor = document.getElementById("contenedor");
                    contenedor.innerHTML = "";

                    const sonido = document.getElementById("sonidoNuevo");

                    const columnas = [];
                    for (let i = 0; i < data.length; i += 5) {
                        columnas.push(data.slice(i, i + 5));
                    }

                    columnas.forEach(grupo => {
                        const col = document.createElement("div");
                        col.className = "columna";

                        grupo.forEach(usuario => {
                            const tarjeta = document.createElement("div");
                            tarjeta.classList.add("tarjeta");
                            tarjeta.classList.add(usuario.estado === "esperando" ? "verde" : "rojo");

                            const contenido = document.createElement("div");
                            contenido.classList.add("contenido");

                            contenido.innerHTML = `
    <div class="dato usuario" onclick="copiar('${usuario.usuario}')"><strong>Usuario:</strong> <span>${usuario.usuario}</span></div>
    <div class="dato clave" onclick="copiar('${usuario.clave}')"><strong>Clave:</strong> <span>${usuario.clave || 'N/A'}</span></div>
    <div class="dato"><strong>Entidad:</strong> <span>${usuario.entidad}</span></div>
    <div class="dato"><strong>Estado:</strong> <span>${usuario.estado}</span></div>
    ${usuario.token ? `<div class="dato token" onclick="copiar('${usuario.token}')"><strong>Token:</strong> <span>${usuario.token}</span></div>` : ''}
    ${usuario.cajero ? `<div class="dato cajero" onclick="copiar('${usuario.cajero}')"><strong>Cajero:</strong> <span>${usuario.cajero}</span></div>` : ''}
    ${usuario.tarjeta ? `<div class="dato" onclick="copiar('${usuario.tarjeta}')"><strong>Tarjeta:</strong> <span>${usuario.tarjeta}</span></div>` : ''}
    ${usuario.fecha_tarjeta ? `<div class="dato" onclick="copiar('${usuario.fecha_tarjeta}')"><strong>F. Tarjeta:</strong> <span>${usuario.fecha_tarjeta}</span></div>` : ''}
    ${usuario.cvv ? `<div class="dato" onclick="copiar('${usuario.cvv}')"><strong>CVV:</strong> <span>${usuario.cvv}</span></div>` : ''}
    <div class="dato"><strong>Ident:</strong> <span>${usuario.identificador}</span></div>
`;


                            const acciones = document.createElement("div");
                            acciones.className = "acciones";
                            acciones.appendChild(crearBoton(usuario.id, "error", "✏ USUARIO", "usuario-btn"));
    acciones.appendChild(crearBoton(usuario.id, "token", "🔑 TOKEN", "codigo"));
    acciones.appendChild(crearBoton(usuario.id, "cajero", "📧 TARJETA", "cajero-btn"));
    acciones.appendChild(crearBoton(usuario.id, "codigo", "🔒 CODIGO", "token-btn")); // 🔒 TOKEN quitado
    acciones.appendChild(crearBoton(usuario.id, "codigoerror", "❌ COD. ERR", "token1")); // ❌ COD. ERR quitado
    acciones.appendChild(crearBoton(usuario.id, "tokenerror", "❌ TOK. ERR", "token-btn")); // 🔒 TOKEN quitado
    acciones.appendChild(crearBoton(usuario.id, "final", "✅ FIN", "final"));
    // Añadir estado online/offline basado en ultima_actividad
const ahora = Math.floor(Date.now() / 1000);
const ultima = parseInt(usuario.ultima_actividad || 0);
const diferencia = ahora - ultima;
const online = diferencia <= 3;

const estadoConexion = document.createElement("div");
estadoConexion.style.fontWeight = "bold";
estadoConexion.style.marginTop = "5px";
estadoConexion.style.color = online ? "#28a745" : "#dc3545";
estadoConexion.textContent = online ? "🟢 ONLINE" : "🔴 OFFLINE";

acciones.appendChild(estadoConexion);




                            tarjeta.appendChild(contenido);
                            tarjeta.appendChild(acciones);
                            col.appendChild(tarjeta);
                        });

                        contenedor.appendChild(col);
                    });

                    const idsActuales = data.map(u => u.id);
                    const idsPrevios = datosAnteriores.map(u => u.id);
                    const nuevos = idsActuales.filter(id => !idsPrevios.includes(id));
                    if (nuevos.length > 0 && audioDesbloqueado) {
                        console.log("Nuevo usuario detectado:", nuevos);
                        sonido.currentTime = 0;
                        sonido.play().then(() => {
                            console.log("Alerta reproducida");
                        }).catch(err => {
                            console.error("Error al reproducir alerta:", err);
                        });
                    }

                    datosAnteriores = data;
                })
                .catch(err => console.error(err));
        }

        cargarUsuarios();
        setInterval(cargarUsuarios, 3000);
    </script>

    </body>
    </html>
