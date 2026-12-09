
<?php

require_once __DIR__ . '/../config/conexion.php';

$mensaje = "";

// REGISTRAR O ACTUALIZAR USUARIO
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int)($_POST["id_usuario"] ?? 0);
    $nombres = trim($_POST["nombres"] ?? "");
    $apellidos = trim($_POST["apellidos"] ?? "");
    $tipo = trim($_POST["tipo_documento"] ?? "");
    $documento = trim($_POST["numero_documento"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");

    if (
        $nombres === "" || $apellidos === "" ||
        $tipo === "" || $documento === "" ||
        !filter_var($correo, FILTER_VALIDATE_EMAIL)
    ) {
        $mensaje = "Verifica los datos obligatorios y el correo.";
    } else {

        // VALIDAR DOCUMENTO Y CORREO DUPLICADOS
        $consulta = $conexion->prepare(
            "SELECT id_usuario FROM usuarios
             WHERE (numero_documento = ? OR correo = ?)
             AND id_usuario != ?"
        );

        $consulta->bind_param("ssi", $documento, $correo, $id);
        $consulta->execute();

        if ($consulta->get_result()->num_rows > 0) {

            $mensaje = "El documento o correo ya está registrado.";

        } else {

            if ($id > 0) {

                $sql = "UPDATE usuarios SET
                        nombres = ?,
                        apellidos = ?,
                        tipo_documento = ?,
                        numero_documento = ?,
                        correo = ?,
                        telefono = ?
                        WHERE id_usuario = ?";

                $stmt = $conexion->prepare($sql);
                $stmt->bind_param(
                    "ssssssi",
                    $nombres,
                    $apellidos,
                    $tipo,
                    $documento,
                    $correo,
                    $telefono,
                    $id
                );

                $stmt->execute();

                $mensaje = "Usuario actualizado correctamente.";

            } else {

                $sql = "INSERT INTO usuarios
                        (nombres, apellidos, tipo_documento,
                         numero_documento, correo, telefono)
                        VALUES (?, ?, ?, ?, ?, ?)";

                $stmt = $conexion->prepare($sql);
                $stmt->bind_param(
                    "ssssss",
                    $nombres,
                    $apellidos,
                    $tipo,
                    $documento,
                    $correo,
                    $telefono
                );

                $stmt->execute();

                $mensaje = "Usuario registrado correctamente.";
            }
        }
    }
}

// ELIMINAR USUARIO (BAJA LOGICA)
if (isset($_GET["eliminar"])) {

    $id = (int)$_GET["eliminar"];

    $stmt = $conexion->prepare(
        "UPDATE usuarios SET activo = 0 WHERE id_usuario = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $mensaje = "Usuario eliminado correctamente.";
}

// CONSULTAR USUARIO PARA EDITAR
$usuarioEditar = null;

if (isset($_GET["editar"])) {

    $id = (int)$_GET["editar"];

    $stmt = $conexion->prepare(
        "SELECT * FROM usuarios
         WHERE id_usuario = ? AND activo = 1"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $usuarioEditar = $stmt->get_result()->fetch_assoc();
}

// CONSULTAR USUARIOS ACTIVOS
$resultado = $conexion->query(
    "SELECT * FROM usuarios
     WHERE activo = 1
     ORDER BY id_usuario DESC"
);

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestión de Usuarios</title>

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
            color: green;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h1>Gestión de Usuarios</h1>

    <p class="mensaje"><?= escapar($mensaje) ?></p>

    <form method="POST">

        <h2><?= $usuarioEditar ? "Editar usuario" : "Registrar usuario" ?></h2>

        <input type="hidden" name="id_usuario"
            value="<?= escapar($usuarioEditar["id_usuario"] ?? "") ?>">

        <input type="text" name="nombres"
            placeholder="Nombres"
            value="<?= escapar($usuarioEditar["nombres"] ?? "") ?>"
            required>

        <input type="text" name="apellidos"
            placeholder="Apellidos"
            value="<?= escapar($usuarioEditar["apellidos"] ?? "") ?>"
            required>

        <select name="tipo_documento" required>
            <option value="">Seleccionar tipo de documento</option>

            <option value="CC"
                <?= ($usuarioEditar["tipo_documento"] ?? "") === "CC" ? "selected" : "" ?>>
                Cédula de ciudadanía
            </option>

            <option value="TI"
                <?= ($usuarioEditar["tipo_documento"] ?? "") === "TI" ? "selected" : "" ?>>
                Tarjeta de identidad
            </option>

            <option value="CE"
                <?= ($usuarioEditar["tipo_documento"] ?? "") === "CE" ? "selected" : "" ?>>
                Cédula de extranjería
            </option>
        </select>

        <input type="text" name="numero_documento"
            placeholder="Número de documento"
            value="<?= escapar($usuarioEditar["numero_documento"] ?? "") ?>"
            required>

        <input type="email" name="correo"
            placeholder="Correo electrónico"
            value="<?= escapar($usuarioEditar["correo"] ?? "") ?>"
            required>

        <input type="text" name="telefono"
            placeholder="Teléfono"
            value="<?= escapar($usuarioEditar["telefono"] ?? "") ?>">

        <button type="submit">
            <?= $usuarioEditar ? "Actualizar usuario" : "Guardar usuario" ?>
        </button>

        <?php if ($usuarioEditar): ?>
            <a href="index.php">Cancelar</a>
        <?php endif; ?>

    </form>

    <div class="contenedor">

        <h2>Listado de usuarios</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Documento</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($usuario = $resultado->fetch_assoc()): ?>

                    <tr>
                        <td><?= escapar($usuario["id_usuario"]) ?></td>
                        <td><?= escapar($usuario["nombres"]) ?></td>
                        <td><?= escapar($usuario["apellidos"]) ?></td>
                        <td><?= escapar($usuario["numero_documento"]) ?></td>
                        <td><?= escapar($usuario["correo"]) ?></td>
                        <td><?= escapar($usuario["telefono"]) ?></td>

                        <td>
                            <a href="?editar=<?= (int)$usuario["id_usuario"] ?>">
                                Editar
                            </a>

                            <a href="?eliminar=<?= (int)$usuario["id_usuario"] ?>"
                               onclick="return confirm('¿Deseas eliminar este usuario?')">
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
