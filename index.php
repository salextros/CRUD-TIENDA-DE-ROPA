<?php

//INICIAMOS EN GIT BASH Y CREAMOS EL PROYECTO CON EL NOMBRE DE TIENDA_ROPA

//para conectar con la base de datos
require_once 'config/db.php';

// Iniciar sesión
session_start();
// Verificar si el usuario ya ha iniciado sesión, si es así, redirigirlo a la página correspondiente según su rol
if (isset($_SESSION['rol'])) {
    if ($_SESSION['rol'] === 'admin') {
        header('Location: admin/index.php');
    } else {
        header('Location: vendedor/index.php');
    }
}

// Verificar si se ha enviado el formulario de inicio de sesión
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos del formulario
    $usuario = $_POST['usuario'];
    $pass = $_POST['pass'];

    // Consulta para verificar el usuario y contraseña
    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE usuario = ?');
    $stmt->execute([$usuario]);
    $user = $stmt->fetch();


    //validación de usuario y contraseña
    if ($user && $pass == $user['pass']) {
        
        // Guardar el rol del usuario en la sesión
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nombre'] = $user['nombre'];
        $_SESSION['rol'] = $user['rol'];

        // Redireccionar según el rol del usuario
        if ($user['rol'] === 'admin') {
            header('Location: admin/index.php');
        } else {
            header('Location: vendedor/index.php');
        }
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}

?>
<!-- bs5 - $ (con este saque todo el formulario principal) inicia aquí -->
<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Login - Almacen_de_ropa </title>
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
    </header>
    <main class="container">
        <h1 class="text-center mt-5 mb-5">Welcome to the Codeman Store</h1>
        <div class="row justify-content-center"> <!-- Con esto hago que los campos usuario y contraseña se haga pequeño osea donde -->
            <div class="col-md-4"> <!-- coloco el usuario y pass (inicia aqui) -->
                <!-- (bs5-card-head-foot) esto es para crear un card y que mi login quede encima de el que no se quede viendo suelto (inicia aqui) -->
                <div class="card">
                    <div class="card-header"></div>
                    <div class="card-body">
                        <!-- form:post - $ (con este creo el formulario post) inicia aquí -->
                        <form action="" method="post">
                            <!--bs5 form-input - (usuario) (con este creo el campo para agregar un nombre o contraseña) inicia aquí -->
                            <div class="mb-3">
                                <label for="" class="form-label">Usuario</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    name="usuario"
                                    id=""
                                    aria-describedby="helpId"
                                    placeholder="Digite su nombre de usuario" required autocomplete="off " />
                                <!--bs5 form-input - (Contraseña) (con este creo el campo para agregar un nombre o contraseña) inicia aquí -->
                                <div class="mb-3">
                                    <label for="" class="form-label">Contraseña</label>
                                    <input
                                        type="password"
                                        class="form-control"
                                        name="pass"
                                        id=""
                                        aria-describedby="helpId"
                                        placeholder="Digte su contraseña" required autocomplete="off" />
                                </div>
                                <!--bs5 form-input - (usuario) (con este creo el campo para agregar un nombre o contraseña) termina aquí -->
                            </div>
                            <!--bs5 form-input - (usuario) (con este creo el campo para agregar un nombre o contraseña) termina aquí -->
                            <!--bs5 form-submit - $ (con este creo el botón) inicia aquí -->
                            <div class="text-center">
                                <button
                                    type="submit"
                                    class="btn btn-primary">
                                    Iniciar sesión
                                </button>
                            </div>
                            <!--bs5 form-submit - $ (con este creo el botón) termina aquí -->
                        </form>
                        <!-- form:post - $ (con este creo el formulario post) termina aquí -->
                    </div>
                    <div class="card-footer text-body-secondary"></div>
                </div> <!-- (bs5-card-head-foot) esto es para crear un card y que mi login quede encima de el que no se quede viendo suelto (termina aqui) -->
            </div> <!-- Con esto hago que los campos usuario y contraseña se haga pequeño osea donde -->
        </div> <!-- coloco el usuario y pass (termina aqui) -->
    </main>
    <footer>
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>

<!-- bs5 - $ (con este saque todo el formulario principal) finaliza aquí -->