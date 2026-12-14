
<?php
require_once __DIR__ . '/config/conexion.php';

$mensaje = "Conexión a la base de datos exitosa.";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema de Gestión Bibliotecaria</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #173b57;
            color: white;
            padding: 25px 40px;
        }

        header h1 {
            margin-bottom: 8px;
        }

        nav {
            background: #102d43;
            padding: 15px 40px;
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            color: #93c5fd;
        }

        .contenedor {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .bienvenida {
            margin-bottom: 25px;
        }

        .estado {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .tarjetas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .tarjeta {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #00000012;
        }

        .tarjeta h3 {
            margin-bottom: 12px;
            color: #173b57;
        }

        .tarjeta p {
            margin-bottom: 20px;
            color: #64748b;
        }

        .boton {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
        }

        .boton:hover {
            background: #1d4ed8;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }
    </style>
</head>

<body>

    <header>
        <h1>📚 Sistema de Gestión Bibliotecaria</h1>
        <p>Administración y control de la biblioteca</p>
    </header>

    <nav>
        <a href="index.php">Inicio</a>
        <a href="libros/">Libros</a>
        <a href="autores/">Autores</a>
        <a href="usuarios/">Usuarios</a>
        <a href="prestamo/">Préstamos</a>
    </nav>

    <main class="contenedor">

        <section class="bienvenida">
            <h2>Bienvenido al sistema</h2>
            <p>Desde este panel puedes administrar la información de la biblioteca.</p>
        </section>

        <div class="estado">
            <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
        </div>

        <section class="tarjetas">

            <article class="tarjeta">
                <h3>📖 Libros</h3>
                <p>Registra, consulta, actualiza y administra los libros.</p>
                <a class="boton" href="libros/">Ingresar</a>
            </article>

            <article class="tarjeta">
                <h3>✍️ Autores</h3>
                <p>Administra la información de los autores.</p>
                <a class="boton" href="autores/">Ingresar</a>
            </article>

            <article class="tarjeta">
                <h3>👥 Usuarios</h3>
                <p>Gestiona los usuarios registrados en la biblioteca.</p>
                <a class="boton" href="usuarios/">Ingresar</a>
            </article>

            <article class="tarjeta">
                <h3>📚 Préstamos</h3>
                <p>Registra préstamos y controla las devoluciones.</p>
                <a class="boton" href="prestamo/">Ingresar</a>
            </article>

        </section>

    </main>

    <footer>
        <p>Sistema de Gestión Bibliotecaria - Proyecto SENA ADSO</p>
    </footer>

</body>
</html>
