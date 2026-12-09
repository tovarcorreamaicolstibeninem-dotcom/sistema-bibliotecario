
<?php

require_once __DIR__ . '/../config/conexion.php';

$mensaje = "";

// REGISTRAR O ACTUALIZAR AUTOR
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_POST["id_autor"] ?? "";
    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $biografia = trim($_POST["biografia"] ?? "");

    if ($nombre === "" || $apellido === "") {

        $mensaje = "El nombre y apellido son obligatorios.";

    } else {

        if ($id !== "") {

            $sql = "UPDATE autores
                    SET nombre = ?, apellido = ?, biografia = ?
                    WHERE id_autor = ?";

            $stmt = $conexion->prepare($sql);
            $stmt->bind_param(
                "sssi",
                $nombre,
                $apellido,
                $biografia,
                $id
            );

            $stmt->execute();

            echo "<script>
    window.location.href = 'index.php?mensaje=actualizado';
</script>";
exit;

        } else {

            $sql = "INSERT INTO autores
                    (nombre, apellido, biografia)
                    VALUES (?, ?, ?)";

            $stmt = $conexion->prepare($sql);
            $stmt->bind_param(
                "sss",
                $nombre,
                $apellido,
                $biografia
            );

            $stmt->execute();

           echo "<script>
    window.location.href = 'index.php?mensaje=registrado';
</script>";
exit;
        }
    }
}

// ELIMINAR AUTOR (BAJA LOGICA)
if (isset($_GET["eliminar"])) {

    $id = (int) $_GET["eliminar"];

    $stmt = $conexion->prepare(
        "UPDATE autores SET activo = 0 WHERE id_autor = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

   echo "<script>
    window.location.href = 'index.php?mensaje=eliminado';
</script>";
exit;
}

// CONSULTAR AUTOR PARA EDITAR
$autorEditar = null;

if (isset($_GET["editar"])) {

    $id = (int) $_GET["editar"];

    $stmt = $conexion->prepare(
        "SELECT * FROM autores
         WHERE id_autor = ? AND activo = 1"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $autorEditar = $stmt->get_result()->fetch_assoc();
}

// CONSULTAR AUTORES ACTIVOS
$resultado = $conexion->query(
    "SELECT * FROM autores
     WHERE activo = 1
     ORDER BY id_autor DESC"
);

// MENSAJES
$mensajes = [
    "registrado" => "Autor registrado correctamente.",
    "actualizado" => "Autor actualizado correctamente.",
    "eliminado" => "Autor eliminado correctamente."
];

if (isset($_GET["mensaje"]) &&
    isset($mensajes[$_GET["mensaje"]])) {

    $mensaje = $mensajes[$_GET["mensaje"]];
}

// FUNCION PARA PROTEGER EL HTML
function escapar($valor) {
    return htmlspecialchars(
        (string)$valor,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Gestión de Autores</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            margin: 30px;
        }

        h1 {
            color: #243b55;
        }

        form, .contenedor {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        input, textarea {
            display: block;
            padding: 10px;
            margin: 10px 0;
            width: 95%;
            max-width: 500px;
        }

        button {
            padding: 10px 18px;
            background: #176b45;
            color: white;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #243b55;
            color: white;
        }

        a {
            margin-right: 8px;
        }

        .mensaje {
            color: green;
            font-weight: bold;
        }

    </style>

</head>

<body>

    <h1>Gestión de Autores</h1>

    <p class="mensaje">
        <?= escapar($mensaje) ?>
    </p>

    <!-- FORMULARIO -->

    <form method="POST">

        <h2>
            <?= $autorEditar
                ? "Editar autor"
                : "Registrar autor" ?>
        </h2>

        <input type="hidden"
               name="id_autor"
               value="<?= escapar(
                   $autorEditar["id_autor"] ?? ""
               ) ?>">

        <input type="text"
               name="nombre"
               placeholder="Nombre del autor"
               value="<?= escapar(
                   $autorEditar["nombre"] ?? ""
               ) ?>"
               required>

        <input type="text"
               name="apellido"
               placeholder="Apellido del autor"
               value="<?= escapar(
                   $autorEditar["apellido"] ?? ""
               ) ?>"
               required>

        <textarea name="biografia"
                  placeholder="Biografía del autor"
                  rows="4"><?= escapar(
                      $autorEditar["biografia"] ?? ""
                  ) ?></textarea>

        <button type="submit">
            <?= $autorEditar
                ? "Actualizar autor"
                : "Guardar autor" ?>
        </button>

        <?php if ($autorEditar): ?>
            <a href="index.php">Cancelar</a>
        <?php endif; ?>

    </form>

    <!-- LISTADO DE AUTORES -->

    <div class="contenedor">

        <h2>Listado de autores</h2>

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Biografía</th>
                    <th>Acciones</th>
                </tr>

            </thead>

            <tbody>

                <?php while ($autor = $resultado->fetch_assoc()): ?>

                    <tr>

                        <td>
                            <?= escapar($autor["id_autor"]) ?>
                        </td>

                        <td>
                            <?= escapar($autor["nombre"]) ?>
                        </td>

                        <td>
                            <?= escapar($autor["apellido"]) ?>
                        </td>

                        <td>
                            <?= escapar($autor["biografia"]) ?>
                        </td>

                        <td>

                            <a href="?editar=<?= (int)$autor["id_autor"] ?>">
                                Editar
                            </a>

                            <a href="?eliminar=<?= (int)$autor["id_autor"] ?>"
                               onclick="return confirm('¿Deseas eliminar este autor?')">
                                Eliminar
                            </a>

                        </td>

                    </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</body>

</html>
