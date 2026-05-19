<!doctype html>
<html lang="es" data-bs-theme="light">

<head>
    <title>Almacen de ropa Time Codeman</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS v5.3.8 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous" />
</head>

<body>
    <header>
        <!-- place navbar here -->
        <!-- Aqui utilice el menú donde podré navegar en mi pagina: bs5-navbar-minimal-ul (Inicio) -->
        <nav class="navbar navbar-expand navbar-light bg-light">
            <ul class="nav navbar-nav">

                <?php
                if ($_SESSION['rol'] == 'admin'):
                ?>
                    <li class="nav-item">
                        <a class="nav-link" href="../admin/index.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../admin/productos.php">Gestionar inventario</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Gestionar usuarios</a>
                    </li>
                <?php
                endif;
                ?>
                <?php
                if ($_SESSION['rol'] == 'empleado'):
                ?>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">ver catalogo</a>
                    <?php
                endif;
                    ?>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Cerrar sesión</a>
                    </li>
            </ul>
        </nav>
        <!-- Aqui utilice el menú donde podré navegar en mi pagina: bs5-navbar-minimal-ul (fin) -->


    </header>
    <main class="container">