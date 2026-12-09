
<?php
require_once __DIR__ . '/../config/conexion.php';

$mensaje = "";

// REGISTRAR O ACTUALIZAR LIBRO
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_POST["id_libro"] ?? "";
    $titulo = trim($_POST["titulo"] ?? "");
    $isbn = trim($_POST["isbn"] ?? "");
    $editorial = trim($_POST["editorial"] ?? "");
    $anio = $_POST["anio_publicacion"] ?: null;
    $categoria = trim($_POST["categoria"] ?? "");
    $total = (int)($_POST["total_ejemplares"] ?? 1);

    if ($titulo === "" || $total < 0) {
        $mensaje = "Verifica el título y la cantidad de ejemplares.";
    } else {
        $isbn = $isbn !== "" ? $isbn : null;
        $editorial = $editorial !== "" ? $editorial : null;
        $categoria = $categoria !== "" ? $categoria : null;

        if ($id !== "") {
            $sql = "UPDATE libros SET titulo=?, isbn=?, editorial=?,
                    anio_publicacion=?, categoria=?, total_ejemplares=?
                    WHERE id_libro=?";

            $stmt = $conexion->prepare($sql);
            $stmt->bind_param(
                "sssssii",
                $titulo, $isbn, $editorial, $anio,
                $categoria, $total, $id
            );
            $stmt->execute();

            $mensaje = "Libro actualizado correctamente.";

        } else {
            $sql = "INSERT INTO libros
                    (titulo, isbn, editorial, anio_publicacion,
                     categoria, total_ejemplares)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $conexion->prepare($sql);
            $stmt->bind_param(
                "sssssi",
                $titulo, $isbn, $editorial, $anio,
                $categoria, $total
            );
            $stmt->execute();

            $mensaje = "Libro registrado correctamente.";
        }
    }
}

// ELIMINAR LIBRO (BAJA LOGICA)
if (isset($_GET["eliminar"])) {

    $id = (int) $_GET["eliminar"];

    $stmt = $conexion->prepare(
        "UPDATE libros SET activo = 0 WHERE id_libro = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

  echo "<script>
    window.location.href = 'index.php?mensaje=eliminado';
</script>";
exit;
}

// CONSULTAR LIBRO PARA EDITAR
$libroEditar = null;

if (isset($_GET["editar"])) {

    $id = (int) $_GET["editar"];

    $stmt = $conexion->prepare(
        "SELECT * FROM libros WHERE id_libro = ? AND activo = 1"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $libroEditar = $stmt->get_result()->fetch_assoc();
}

// CONSULTAR LIBROS ACTIVOS
$resultado = $conexion->query(
    "SELECT * FROM libros WHERE activo = 1 ORDER BY id_libro DESC"
);

if (isset($_GET["mensaje"])) {
    $mensaje = "Libro eliminado correctamente.";
}

function escapar($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestión de Libros</title>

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

        input {
            padding: 10px;
            margin: 6px;
            width: 220px;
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

    <h1>Gestión de Libros</h1>

    <p class="mensaje"><?= escapar($mensaje) ?></p>

    <form method="POST">

        <h2><?= $libroEditar ? "Editar libro" : "Registrar libro" ?></h2>

        <input type="hidden" name="id_libro"
               value="<?= escapar($libroEditar["id_libro"] ?? "") ?>">

        <input type="text" name="titulo"
               placeholder="Título del libro"
               value="<?= escapar($libroEditar["titulo"] ?? "") ?>"
               required>

        <input type="text" name="isbn"
               placeholder="ISBN"
               value="<?= escapar($libroEditar["isbn"] ?? "") ?>">

        <input type="text" name="editorial"
               placeholder="Editorial"
               value="<?= escapar($libroEditar["editorial"] ?? "") ?>">

        <input type="number" name="anio_publicacion"
               placeholder="Año de publicación"
               min="1901" max="2155"
               value="<?= escapar($libroEditar["anio_publicacion"] ?? "") ?>">

        <input type="text" name="categoria"
               placeholder="Categoría"
               value="<?= escapar($libroEditar["categoria"] ?? "") ?>">

        <input type="number" name="total_ejemplares"
               placeholder="Ejemplares"
               min="0"
               value="<?= escapar($libroEditar["total_ejemplares"] ?? 1) ?>"
               required>

        <button type="submit">
            <?= $libroEditar ? "Actualizar libro" : "Guardar libro" ?>
        </button>

        <?php if ($libroEditar): ?>
            <a href="index.php">Cancelar edición</a>
        <?php endif; ?>

    </form>

    <div class="contenedor">

        <h2>Listado de libros</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>ISBN</th>
                    <th>Editorial</th>
                    <th>Año</th>
                    <th>Categoría</th>
                    <th>Ejemplares</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($libro = $resultado->fetch_assoc()): ?>

                    <tr>
                        <td><?= escapar($libro["id_libro"]) ?></td>
                        <td><?= escapar($libro["titulo"]) ?></td>
                        <td><?= escapar($libro["isbn"]) ?></td>
                        <td><?= escapar($libro["editorial"]) ?></td>
                        <td><?= escapar($libro["anio_publicacion"]) ?></td>
                        <td><?= escapar($libro["categoria"]) ?></td>
                        <td><?= escapar($libro["total_ejemplares"]) ?></td>

                        <td>
                            <a href="?editar=<?= (int)$libro["id_libro"] ?>">
                                Editar
                            </a>

                            <a href="?eliminar=<?= (int)$libro["id_libro"] ?>"
                               onclick="return confirm('¿Deseas eliminar este libro?')">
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
