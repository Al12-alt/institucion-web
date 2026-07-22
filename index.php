<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión - Logo Fox</title>
    <style>
        /* --- TUS ESTILOS ORIGINALES --- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: grid;
            grid-template-areas: 
                "header header"
                "nav nav"
                "content sidebar"
                "footer footer";
            grid-template-columns: 1fr 300px;
            grid-template-rows: auto auto 1fr auto;
            min-height: 100vh;
            background-color: #f4f7f6;
        }

        header { grid-area: header; background-color: #0d8696; color: white; padding: 15px 30px; display: flex; align-items: center; gap: 20px; }
        header img { height: 60px; width: auto; filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.2)); }
        header h1 { margin: 0; font-size: 1.8rem; text-transform: uppercase; letter-spacing: 1px; }

        nav { grid-area: nav; background-color: #e67e22; padding: 12px; display: flex; justify-content: center; flex-wrap: wrap; gap: 25px; }
        nav a { color: white; text-decoration: none; font-weight: bold; font-size: 0.9rem; text-transform: uppercase; transition: opacity 0.3s; }
        nav a:hover { opacity: 0.8; text-decoration: underline; }

        main { grid-area: content; padding: 40px; display: flex; justify-content: center; }
        form { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 500px; }
        form h2 { margin-top: 0; color: #333; border-bottom: 2px solid #f4f7f6; padding-bottom: 10px; }
        fieldset { border: 1px solid #eee; border-radius: 8px; margin-bottom: 20px; padding: 20px; }
        legend { font-weight: bold; color: #e67e22; padding: 0 10px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-size: 1rem; }
        
        button { width: 100%; padding: 15px; background-color: #0d8696; color: white; border: none; border-radius: 5px; font-size: 1rem; font-weight: bold; cursor: pointer; transition: background 0.3s ease; }
        button:hover { background-color: #0a6b78; }

        aside { grid-area: sidebar; background-color: #ffffff; padding: 25px; border-left: 1px solid #eee; }
        aside h3 { color: #2d2d2d; border-bottom: 2px solid #e67e22; padding-bottom: 10px; font-size: 1.1rem; }
        .task-list { list-style: none; padding: 0; }
        .task-list li { padding: 12px 0; border-bottom: 1px solid #f9f9f9; color: #666; font-size: 0.9rem; }
        .note-box { background-color: #fff9f4; border-left: 4px solid #e67e22; padding: 15px; margin-top: 20px; font-size: 0.85rem; line-height: 1.4; }

        footer { grid-area: footer; background-color: #2d2d2d; color: #bdc3c7; text-align: center; padding: 20px; font-size: 0.8rem; letter-spacing: 1px; }

        /* --- NUEVOS ESTILOS PARA EL MENSAJE DE ÉXITO (POP-UP) --- */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .modal-content {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 15px 50px rgba(0,0,0,0.5);
            animation: zoomIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modal-content img {
            width: 120px;
            height: auto;
            margin-bottom: 15px;
        }

        .modal-content h2 {
            color: #2d2d2d;
            margin: 10px 0;
            font-size: 1.8rem;
        }

        .btn-continuar {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 35px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            width: auto;
        }

        @keyframes zoomIn {
            from { transform: scale(0.5); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        @media (max-width: 850px) {
            body { grid-template-areas: "header" "nav" "content" "sidebar" "footer"; grid-template-columns: 1fr; }
            aside { border-left: none; border-top: 1px solid #eee; }
        }
    </style>
</head>
<body>

    <?php if (isset($_GET['registro']) && $_GET['registro'] == 'exito'): ?>
    <div class="modal-overlay" id="modalExito">
        <div class="modal-content">
            <img src="zorro1.png" alt="Registro Exitoso">
            <h2>¡REGISTRO EXITOSO! 😊</h2>
            <p>Bienvenido al sistema. Tu cuenta ha sido creada correctamente.</p>
            <button class="btn-continuar" onclick="cerrarModal()">Continuar</button>
        </div>
    </div>
    <?php endif; ?>

    <header>
        <img src="zorro1.png" alt="Logo Fox">
        <h1>Sistema de Gestión</h1>
    </header>

    <nav>
        <a href="index.php">Inicio</a>
        <a href="usuarios.html">Usuarios</a>
        <a href="barra de tarea.html">Barra de tareas</a>
        <a href="soporte tecnico.html">Soporte tecnico</a>
    </nav>

    <main>
        <form action="procesar.php" method="POST">
            <h2>Registro de Datos</h2>
            <fieldset>
                <legend>Datos Personales</legend>
                <label for="nombres">Nombres</label>
                <input type="text" id="nombres" name="nombres" placeholder="Ej: Jose" required>

                <label for="apellidos">Apellidos</label>
                <input type="text" id="apellidos" name="apellidos" placeholder="Ej: Reyes">
            </fieldset>

            <fieldset>
                <legend>Seguridad</legend>
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" required placeholder="ejemplo@correo.com">

                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" minlength="7" required>
            </fieldset>

            <button type="submit">Ingresar al Sistema</button>
        </form>
    </main>

    <aside>
        <h3>PANEL DE NUEVOS INGRESOS</h3>
        <ul class="task-list">
            <?php
            if (isset($conexion)) {
                $query = "SELECT nombres, apellidos FROM usuarios ORDER BY nombres DESC LIMIT 10";
                $res = mysqli_query($conexion, $query);

                if ($res && mysqli_num_rows($res) > 0) {
                    while($fila = mysqli_fetch_assoc($res)) {
                        echo "<li>🔸 " . htmlspecialchars($fila['nombres']) . " " . htmlspecialchars($fila['apellidos']) . "</li>";
                    }
                } else {
                    echo "<li>ℹ️ Sin usuarios registrados</li>";
                }
            }
            ?>
        </ul>

        <div class="note-box">
            <strong>Nota importante:</strong><br>
            Si tiene alguna duda, comuníquese con soporte técnico.
        </div>
    </aside>

    <footer>
        <p>POWERED BY ALEX &copy; 2026 | Todos los derechos reservados</p>
    </footer>

    <script>
        function cerrarModal() {
            const modal = document.getElementById('modalExito');
            if (modal) {
                modal.style.display = 'none';
                // Esto limpia el "?registro=exito" de la barra de direcciones
                window.history.replaceState({}, document.title, window.location.pathname);
            }
        }
    </script>

</body>
</html>