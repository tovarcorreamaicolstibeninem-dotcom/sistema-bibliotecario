<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Módulo Préstamos — Sistema Bibliotecario</title>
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
          <li><a href="usuarios.php" class="nav-link">Usuarios</a></li>
          <li><a href="prestamos.php" class="nav-link active">Préstamos</a></li>
        </ul>
      </nav>
    </aside>

    <main class="main-content">
      <header class="page-header">
        <div>
          <h1 class="page-title">Gestión de Préstamos</h1>
          <p class="page-subtitle">Controla préstamos activos, fechas de vencimiento y devoluciones.</p>
        </div>
        <a href="prestamos_crear.php" class="btn btn-primary">+ Registrar préstamo</a>
      </header>

      <section class="card">
        <form method="GET" action="prestamos.php" class="toolbar">
          <div class="filters-group">
            <input
              type="text"
              name="buscar"
              class="form-control"
              placeholder="Buscar por socio, libro o código..."
            />
            <select name="estado" class="form-select">
              <option value="">Todos los estados</option>
              <option value="activo">Activo</option>
              <option value="vencido">Vencido</option>
              <option value="devuelto">Devuelto</option>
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
                <th>Código</th>
                <th>Socio</th>
                <th>Libro</th>
                <th>Fecha préstamo</th>
                <th>Vencimiento</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>PR-1024</td>
                <td>Ana María López</td>
                <td>Cien años de soledad</td>
                <td>2026-12-01</td>
                <td>2026-12-16</td>
                <td><span class="badge badge-success">Activo</span></td>
                <td class="actions-cell">
                  <a href="prestamos_devolver.php?id=1024" class="btn btn-secondary btn-sm">Devolver</a>
                </td>
              </tr>
              <tr>
                <td>PR-1019</td>
                <td>Luis Herrera</td>
                <td>Clean Code</td>
                <td>2026-11-20</td>
                <td>2026-12-05</td>
                <td><span class="badge badge-danger">Vencido</span></td>
                <td class="actions-cell">
                  <a href="prestamos_devolver.php?id=1019" class="btn btn-secondary btn-sm">Devolver</a>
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