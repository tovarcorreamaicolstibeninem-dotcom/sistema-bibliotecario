
<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    $conexion = new mysqli(
        'db',
        'biblioteca',
        'biblioteca_dev',
        'biblioteca',
        3306
    );

    $conexion->set_charset('utf8mb4');

} catch (mysqli_sql_exception $error) {

    die("Error al conectar con MySQL: " . $error->getMessage());

}
