<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Módulo Usuarios — Sistema Bibliotecario</title>
  <link rel="stylesheet" href="css/estilos.css" />
</head>
<body>
  <div class="app-layout">
    <aside class="sidebar">
      <div class="sidebar-brand">Gestión Bibliotecaria</div>
      <nav>
        <ul class="nav-menu">
          <li><a href="index.php" class="nav-link">Panel principal</a></li>
          <li><a href="libros.php" class="nav-link">Libros</a></li>
          <li><a href="autores.php" class="nav-link">Autores</a></li>
          <li><a href="usuarios.php" class="nav-link active">Usuarios</a></li>
          <li><a href="prestamos.php" class="nav-link">Préstamos</a></li>
        </ul>
      </nav>
    </aside>

    <main class="main-content">
      <header class="page-header">
        <div>
          <h1 class="page-title">Gestión de Usuarios</h1>
          <p class="page-subtitle">Consulta socios y personal del sistema, roles y estado de cuenta.</p>
        </div>
        <a href="usuarios_crear.php" class="btn btn-primary">+ Nuevo usuario</a>
      </header>

      <section class="card">
        <form method="GET" action="usuarios.php" class="toolbar">
          <div class="filters-group">
            <input
              type="text"
              name="buscar"
              class="form-control"
              placeholder="Buscar por nombre, correo o documento..."
            />
            <select name="rol" class="form-select">
              <option value="">Todos los roles</option>
              <option value="bibliotecario">Bibliotecario</option>
              <option value="socio">Socio</option>
            </select>
            <select name="estado" class="form-select">
              <option value="">Todos los estados</option>
              <option value="activo">Activo</option>
              <option value="inactivo">Inactivo</option>
            </select>
          </div>
          <button type="submit" class="btn btn-secondary">Filtrar</button>
        </form>
      </section>

      <section class="card">
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Ana María López</td>
                <td>ana.lopez@ejemplo.com</td>
                <td>Socio</td>
                <td><span class="badge badge-success">Activo</span></td>
                <td class="actions-cell">
                  <a href="usuarios_editar.php?id=1" class="btn btn-secondary btn-sm">Editar</a>
                  <a href="usuarios_estado.php?id=1" class="btn btn-danger btn-sm">Desactivar</a>
                </td>
              </tr>
              <tr>
                <td>Carlos Ruiz</td>
                <td>carlos.ruiz@ejemplo.com</td>
                <td>Bibliotecario</td>
                <td><span class="badge badge-success">Activo</span></td>
                <td class="actions-cell">
                  <a href="usuarios_editar.php?id=2" class="btn btn-secondary btn-sm">Editar</a>
                  <a href="usuarios_estado.php?id=2" class="btn btn-danger btn-sm">Desactivar</a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>
</body>
</html>