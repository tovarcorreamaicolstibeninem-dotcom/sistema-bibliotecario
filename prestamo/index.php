
<?php

require_once __DIR__ . '/../config/conexion.php';

$mensaje = "";
$tipoMensaje = "exito";

// REGISTRAR PRESTAMO O DEVOLUCION
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $accion = $_POST["accion"] ?? "";

    // REGISTRAR PRESTAMO
    if ($accion === "registrar") {

        $idUsuario = (int)($_POST["id_usuario"] ?? 0);
        $idLibro = (int)($_POST["id_libro"] ?? 0);
        $fechaPrestamo = $_POST["fecha_prestamo"] ?? "";
        $fechaVencimiento = $_POST["fecha_vencimiento"] ?? "";

        if (
            $idUsuario <= 0 ||
            $idLibro <= 0 ||
            $fechaPrestamo === "" ||
            $fechaVencimiento === "" ||
            $fechaVencimiento < $fechaPrestamo
        ) {
            $mensaje = "Verifica los datos y las fechas del préstamo.";
            $tipoMensaje = "error";

        } else {

            try {

                $conexion->begin_transaction();

                // BLOQUEAR LIBRO PARA VALIDAR DISPONIBILIDAD
                $stmt = $conexion->prepare(
                    "SELECT total_ejemplares
                     FROM libros
                     WHERE id_libro = ? AND activo = 1
                     FOR UPDATE"
                );

                $stmt->bind_param("i", $idLibro);
                $stmt->execute();

                $libro = $stmt->get_result()->fetch_assoc();

                if (!$libro) {
                    throw new Exception("El libro no existe o está inactivo.");
                }

                // VALIDAR USUARIO
                $stmt = $conexion->prepare(
                    "SELECT id_usuario
                     FROM usuarios
                     WHERE id_usuario = ? AND activo = 1"
                );

                $stmt->bind_param("i", $idUsuario);
                $stmt->execute();

                if (!$stmt->get_result()->fetch_assoc()) {
                    throw new Exception("El usuario no existe o está inactivo.");
                }

                // CONTAR PRESTAMOS ACTIVOS DEL LIBRO
                $stmt = $conexion->prepare(
                    "SELECT COUNT(*) AS prestados
                     FROM prestamos
                     WHERE id_libro = ?
                     AND fecha_devolucion IS NULL"
                );

                $stmt->bind_param("i", $idLibro);
                $stmt->execute();

                $prestados = $stmt->get_result()->fetch_assoc();

                $disponibles =
                    (int)$libro["total_ejemplares"] -
                    (int)$prestados["prestados"];

                if ($disponibles <= 0) {
                    throw new Exception("No hay ejemplares disponibles de este libro.");
                }

                // GUARDAR PRESTAMO
                $stmt = $conexion->prepare(
                    "INSERT INTO prestamos
                    (id_usuario, id_libro, fecha_prestamo, fecha_vencimiento)
                    VALUES (?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "iiss",
                    $idUsuario,
                    $idLibro,
                    $fechaPrestamo,
                    $fechaVencimiento
                );

                $stmt->execute();

                $conexion->commit();

                $mensaje = "Préstamo registrado correctamente.";

            } catch (Throwable $error) {

                $conexion->rollback();

                $mensaje = $error->getMessage();
                $tipoMensaje = "error";
            }
        }
    }

    // REGISTRAR DEVOLUCION
    if ($accion === "devolver") {

        $idPrestamo = (int)($_POST["id_prestamo"] ?? 0);

        if ($idPrestamo > 0) {

            $stmt = $conexion->prepare(
                "UPDATE prestamos
                 SET fecha_devolucion = CURDATE()
                 WHERE id_prestamo = ?
                 AND fecha_devolucion IS NULL"
            );

            $stmt->bind_param("i", $idPrestamo);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $mensaje = "Devolución registrada correctamente.";
            } else {
                $mensaje = "El préstamo no existe o ya fue devuelto.";
                $tipoMensaje = "error";
            }

        } else {
            $mensaje = "Identificador de préstamo inválido.";
            $tipoMensaje = "error";
        }
    }
}

// CONSULTAR USUARIOS ACTIVOS
$usuarios = $conexion->query(
    "SELECT id_usuario, nombres, apellidos
     FROM usuarios
     WHERE activo = 1
     ORDER BY nombres"
);

// CONSULTAR LIBROS ACTIVOS
$libros = $conexion->query(
    "SELECT
        l.id_libro,
        l.titulo,
        l.total_ejemplares -
        (
            SELECT COUNT(*)
            FROM prestamos p
            WHERE p.id_libro = l.id_libro
            AND p.fecha_devolucion IS NULL
        ) AS disponibles
     FROM libros l
     WHERE l.activo = 1
     HAVING disponibles > 0
     ORDER BY l.titulo"
);

// CONSULTAR TODOS LOS PRESTAMOS
$resultado = $conexion->query(
    "SELECT
        p.id_prestamo,
        p.fecha_prestamo,
        p.fecha_vencimiento,
        p.fecha_devolucion,
        u.nombres,
        u.apellidos,
        l.titulo
     FROM prestamos p
     INNER JOIN usuarios u
        ON p.id_usuario = u.id_usuario
     INNER JOIN libros l
        ON p.id_libro = l.id_libro
     ORDER BY p.id_prestamo DESC"
);

// FUNCION PARA PROTEGER HTML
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

    <title>Gestión de Préstamos</title>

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

        input, select {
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
            border-radius: 5px;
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

        .mensaje {
            padding: 12px;
            border-radius: 5px;
            background: #dff5e5;
            color: #176b45;
        }

        .error {
            background: #ffe1e1;
            color: #a00000;
        }

        .estado {
            font-weight: bold;
        }

    </style>

</head>

<body>

    <h1>Gestión de Préstamos</h1>

    <?php if ($mensaje !== ""): ?>
        <p class="mensaje <?= $tipoMensaje === 'error' ? 'error' : '' ?>">
            <?= escapar($mensaje) ?>
        </p>
    <?php endif; ?>

    <!-- FORMULARIO DE PRESTAMOS -->

    <form method="POST">

        <h2>Registrar préstamo</h2>

        <input type="hidden" name="accion" value="registrar">

        <label>Seleccionar usuario:</label>

        <select name="id_usuario" required>

            <option value="">Seleccionar usuario</option>

            <?php while ($usuario = $usuarios->fetch_assoc()): ?>

                <option value="<?= (int)$usuario["id_usuario"] ?>">
                    <?= escapar(
                        $usuario["nombres"] . " " . $usuario["apellidos"]
                    ) ?>
                </option>

            <?php endwhile; ?>

        </select>

        <label>Seleccionar libro disponible:</label>

        <select name="id_libro" required>

            <option value="">Seleccionar libro</option>

            <?php while ($libro = $libros->fetch_assoc()): ?>

                <option value="<?= (int)$libro["id_libro"] ?>">
                    <?= escapar($libro["titulo"]) ?>
                    - Disponibles: <?= (int)$libro["disponibles"] ?>
                </option>

            <?php endwhile; ?>

        </select>

        <label>Fecha del préstamo:</label>

        <input type="date"
               name="fecha_prestamo"
               value="<?= date('Y-m-d') ?>"
               required>

        <label>Fecha de vencimiento:</label>

        <input type="date"
               name="fecha_vencimiento"
               value="<?= date('Y-m-d', strtotime('+15 days')) ?>"
               min="<?= date('Y-m-d') ?>"
               required>

        <button type="submit">
            Registrar préstamo
        </button>

    </form>

    <!-- LISTADO DE PRESTAMOS -->

    <div class="contenedor">

        <h2>Listado de préstamos</h2>

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Libro</th>
                    <th>Fecha préstamo</th>
                    <th>Vencimiento</th>
                    <th>Devolución</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>

            </thead>

            <tbody>

                <?php while ($prestamo = $resultado->fetch_assoc()): ?>

                    <tr>

                        <td>
                            <?= escapar($prestamo["id_prestamo"]) ?>
                        </td>

                        <td>
                            <?= escapar(
                                $prestamo["nombres"] . " " .
                                $prestamo["apellidos"]
                            ) ?>
                        </td>

                        <td>
                            <?= escapar($prestamo["titulo"]) ?>
                        </td>

                        <td>
                            <?= escapar($prestamo["fecha_prestamo"]) ?>
                        </td>

                        <td>
                            <?= escapar($prestamo["fecha_vencimiento"]) ?>
                        </td>

                        <td>
                            <?= escapar(
                                $prestamo["fecha_devolucion"] ?? "Pendiente"
                            ) ?>
                        </td>

                        <td class="estado">

                            <?php if ($prestamo["fecha_devolucion"] !== null): ?>

                                Devuelto

                            <?php elseif ($prestamo["fecha_vencimiento"] < date('Y-m-d')): ?>

                                Vencido

                            <?php else: ?>

                                Pendiente

                            <?php endif; ?>

                        </td>

                        <td>

                            <?php if ($prestamo["fecha_devolucion"] === null): ?>

                                <form method="POST">

                                    <input type="hidden"
                                           name="accion"
                                           value="devolver">

                                    <input type="hidden"
                                           name="id_prestamo"
                                           value="<?= (int)$prestamo["id_prestamo"] ?>">

                                    <button type="submit">
                                        Registrar devolución
                                    </button>

                                </form>

                            <?php else: ?>

                                Sin acciones

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</body>

</html>
