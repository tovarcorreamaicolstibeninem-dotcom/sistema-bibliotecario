<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Módulo Libros — Sistema Bibliotecario</title>
  <link rel="stylesheet" href="css/estilos.css" />
</head>
<body>
  <div class="app-layout">
    <!-- Navegación entre módulos -->
    <aside class="sidebar">
      <div class="sidebar-brand">Gestión Bibliotecaria</div>
      <nav>
        <ul class="nav-menu">
          <li><a href="index.php" class="nav-link">Panel principal</a></li>
          <li><a href="libros.php" class="nav-link active">Libros</a></li>
          <li><a href="autores.php" class="nav-link">Autores</a></li>
          <li><a href="usuarios.php" class="nav-link">Usuarios</a></li>
          <li><a href="prestamos.php" class="nav-link">Préstamos</a></li>
        </ul>
      </nav>
    </aside>

    <!-- Contenido principal -->
    <main class="main-content">
      <header class="page-header">
        <div>
          <h1 class="page-title">Gestión de Libros</h1>
          <p class="page-subtitle">Consulta, filtra y administra el catálogo y la disponibilidad de ejemplares.</p>
        </div>
        <a href="libros_crear.php" class="btn btn-primary">+ Nuevo libro</a>
      </header>

      <!-- Barra de búsqueda y filtros -->
      <section class="card">
        <form method="GET" action="libros.php" class="toolbar">
          <div class="filters-group">
            <input
              type="text"
              name="buscar"
              class="form-control"
              placeholder="Buscar por título, autor o ISBN..."
            />
            <select name="estado" class="form-select">
              <option value="">Todos los estados</option>
              <option value="disponible">Disponible</option>
              <option value="prestado">Prestado</option>
              <option value="agotado">Sin ejemplares</option>
            </select>
          </div>
          <button type="submit" class="btn btn-secondary">Filtrar</button>
        </form>
      </section>

      <!-- Tabla de libros -->
      <section class="card">
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>Código / ISBN</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Disponibles</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>978-958-0001-1</td>
                <td>Cien años de soledad</td>
                <td>Gabriel García Márquez</td>
                <td>3 / 4</td>
                <td><span class="badge badge-success">Disponible</span></td>
                <td class="actions-cell">
                  <a href="libros_editar.php?id=1" class="btn btn-secondary btn-sm">Editar</a>
                  <a href="libros_eliminar.php?id=1" class="btn btn-danger btn-sm">Eliminar</a>
                </td>
              </tr>
              <tr>
                <td>978-958-0002-8</td>
                <td>Clean Code</td>
                <td>Robert C. Martin</td>
                <td>0 / 2</td>
                <td><span class="badge badge-warning">Prestado</span></td>
                <td class="actions-cell">
                  <a href="libros_editar.php?id=2" class="btn btn-secondary btn-sm">Editar</a>
                  <a href="libros_eliminar.php?id=2" class="btn btn-danger btn-sm">Eliminar</a>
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