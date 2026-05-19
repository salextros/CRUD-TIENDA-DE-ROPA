<?php
session_start();
// Verificar si el usuario ha iniciado sesión, si no, redirigirlo a la página de inicio de sesión
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header('Location: ../index.php');
    exit();
}

include '../templates/header.php';
?>

   <!-- CODIGO DEL PROFE DEL CURSO -->

 <!-- <h1 class="mt-5">Interfaz del administrador</h1>
<h3 class="mt-3">Bienvenido al sistema, <strong> <?php echo $_SESSION['nombre']; ?>! </strong>.</h3>
<p>Desde aquí puedes gestionar el inventario y los usuarios.</p> -->

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow border-0 rounded-4">

                <img src="../uploads/banner.png"
                     class="card-img-top rounded-top-4 mx-auto d-block"
                     alt="Imagen vendedor"
                     style="max-height: 300px; object-fit: contain;">

                <div class="card-body text-center">
                    <h1 class="fw-bold">Interfaz del administrador</h1>

                    <h3 class="mt-3">
                        Bienvenido al sistema,
                        <strong><?php echo $_SESSION['nombre']; ?>!</strong>
                    </h3>

                    <p class="lead">
                       Desde aquí puedes gestionar el inventario y los usuarios.
                    </p>

                    <a href="catalogo.php" class="btn btn-primary btn-lg">
                        Ver catálogo
                    </a>
                </div>

            </div>

        </div>
    </div>

</div>

<?php
include '../templates/footer.php';
?>