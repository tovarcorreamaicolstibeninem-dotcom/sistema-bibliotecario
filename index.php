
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
</head>
<body>

    <h1>Sistema de Gestión Bibliotecaria</h1>

    <p>
        <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
    </p>

</body>
</html>
