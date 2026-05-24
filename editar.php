<?php

include("conexion.php");

$id = $_GET['id'];

$consulta = "SELECT * FROM estudiantes WHERE id='$id'";
$resultado = mysqli_query($conexion, $consulta);

$fila = mysqli_fetch_assoc($resultado);

if(isset($_POST['actualizar'])){

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $carrera = $_POST['carrera'];

    $actualizar = "UPDATE estudiantes 
    SET nombre='$nombre',
        correo='$correo',
        carrera='$carrera'
    WHERE id='$id'";

    mysqli_query($conexion, $actualizar);

    header("Location: index.php");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Estudiante</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="container mt-5">

<h1 class="text-center">Editar Estudiante</h1>

<form method="POST">

    <input type="text"
           name="nombre"
           value="<?php echo $fila['nombre']; ?>"
           class="form-control mb-2"
           required>

    <input type="email"
           name="correo"
           value="<?php echo $fila['correo']; ?>"
           class="form-control mb-2"
           required>

    <input type="text"
           name="carrera"
           value="<?php echo $fila['carrera']; ?>"
           class="form-control mb-2"
           required>

    <button type="submit"
            name="actualizar"
            class="btn btn-success">

        Actualizar

    </button>

</form>

</body>
</html>