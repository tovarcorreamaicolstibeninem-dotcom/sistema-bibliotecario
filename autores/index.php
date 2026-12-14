<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Módulo Autores — Sistema Bibliotecario</title>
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
          <li><a href="autores.php" class="nav-link active">Autores</a></li>
          <li><a href="usuarios.php" class="nav-link">Usuarios</a></li>
          <li><a href="prestamos.php" class="nav-link">Préstamos</a></li>
        </ul>
      </nav>
    </aside>

    <main class="main-content">
      <header class="page-header">
        <div>
          <h1 class="page-title">Gestión de Autores</h1>
          <p class="page-subtitle">Administra el catálogo de autores y los libros asociados a cada uno.</p>
        </div>
        <a href="autores_crear.php" class="btn btn-primary">+ Nuevo autor</a>
      </header>

      <section class="card">
        <form method="GET" action="autores.php" class="toolbar">
          <div class="filters-group">
            <input
              type="text"
              name="buscar"
              class="form-control"
              placeholder="Buscar por nombre o nacionalidad..."
            />
            <select name="nacionalidad" class="form-select">
              <option value="">Todas las nacionalidades</option>
              <option value="Colombia">Colombia</option>
              <option value="Estados Unidos">Estados Unidos</option>
              <option value="España">España</option>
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
                <th>ID</th>
                <th>Nombre completo</th>
                <th>Nacionalidad</th>
                <th>Libros registrados</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>#01</td>
                <td>Gabriel García Márquez</td>
                <td>Colombia</td>
                <td><span class="badge badge-success">4 libros</span></td>
                <td class="actions-cell">
                  <a href="autores_editar.php?id=1" class="btn btn-secondary btn-sm">Editar</a>
                  <a href="autores_eliminar.php?id=1" class="btn btn-danger btn-sm">Eliminar</a>
                </td>
              </tr>
              <tr>
                <td>#02</td>
                <td>Robert C. Martin</td>
                <td>Estados Unidos</td>
                <td><span class="badge badge-success">2 libros</span></td>
                <td class="actions-cell">
                  <a href="autores_editar.php?id=2" class="btn btn-secondary btn-sm">Editar</a>
                  <a href="autores_eliminar.php?id=2" class="btn btn-danger btn-sm">Eliminar</a>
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