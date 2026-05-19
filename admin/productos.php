<?php
//para conectar con la base de datos
require_once '../config/db.php';

session_start();

// Verificar si el usuario ha iniciado sesión, si no, redirigirlo a la página de inicio de sesión
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header('Location: ../index.php');
    exit();
}
// Aquí puedes agregar la lógica para gestionar el inventario de ropa, como agregar, editar o eliminar productos.
if(isset($_POST['agregar'])){
    // Aquí puedes agregar la lógica para procesar el formulario de agregar prenda
    // Por ejemplo, puedes guardar la información en una base de datos o en un archivo
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
   
    // Procesamiento de la imagen (puedes agregar validaciones y almacenamiento en el servidor)
    $nombre_imagen = $_FILES [ 'imagen']['name'];
    $ruta_temporal = $_FILES [ 'imagen']['tmp_name'];
    $ruta_destino = '../uploads/' . $nombre_imagen;

    //MOVEMOS LA IMAGEN A LA CARPETA DE DESTINO Y GUARDAMOS LA INFORMACIÓN EN LA BASE DE DATOS O ARCHIVO
    if(move_uploaded_file($ruta_temporal, $ruta_destino)){
        //Insertar la información del producto en la base de datos o archivo
        $stmt = $pdo->prepare("INSERT INTO productos (nombre, precio, stock, imagen) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $precio, $stock, $nombre_imagen]);
        header('Location: productos.php');
    }
}

include '../templates/header.php';
?>

<!-- CODIGO DEL PROFE DEL CURSO -->

<h2 class="mt-4 mb-4 text-center">Gestión de inventario de ropa</h2>

<!-- bs5-card-head-foot inicio-->
<div class="card">
    <div class="card-header">Agregar nueva prenda</div>
    <div class="card-body">

        <!-- form:post inicio-->
        <form action="" method="post" enctype="multipart/form-data">
            <!-- bs5-form-input - nombre de la prenda - inicio -->
            <div class="mb-3">
                <label for="" class="form-label">Nombre de la prenda</label>
                <input
                    type="text"
                    class="form-control"
                    name="nombre"
                    id=""
                    aria-describedby="helpId"
                    placeholder="Digite el nombre de la prenda"
                    autocomplete="off"
                    required />
            </div>
            <!-- bs5-form-input - nombre de la prenda - fin -->

            <!-- bs5-form-input - Precio - inicio -->
            <div class="mb-3">
                <label for="" class="form-label">Precio</label>
                <input
                    type="number"
                    class="form-control"
                    name="precio"
                    id=""
                    aria-describedby="helpId"
                    placeholder="Digite el precio de la prenda"
                    autocomplete="off"
                    required />
            </div>
            <!-- bs5-form-input - Precio - fin -->

            <!-- bs5-form-input - Stock - inicio -->
            <div class="mb-3">
                <label for="" class="form-label">Stock</label>
                <input
                    type="number"
                    class="form-control"
                    name="stock"
                    id=""
                    aria-describedby="helpId"
                    placeholder="Digite la cantidad del stock de la prenda"
                    autocomplete="off"
                    required />
            </div>
            <!-- bs5-form-input - Stock - fin -->

            <!-- bs5-form-input - imagen - inicio -->
            <div class="mb-3">
                <label for="" class="form-label">Imagen:</label>
                <input
                    type="file"
                    class="form-control"
                    name="imagen"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                    required />
            </div>
            <!-- bs5-form-input - imagen - fin -->

            <!--  Creación de botón - inicio -->
            <div class="text-center">
                <button type="submit" class="btn btn-primary"   name="agregar" >Agregar prenda</button>
            </div>
            <!--  Creación de botón - fin -->
        </form>
        <!-- form:post fin-->
    </div>
    <div class="card-footer text-body-secondary"></div>
</div>
<!-- bs5-card-head-foot fin-->


<?php
include '../templates/footer.php';
?>