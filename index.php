<?php
include("conexion.php");

if(isset($_POST['guardar'])){

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $carrera = $_POST['carrera'];

    $insertar = "INSERT INTO estudiantes(nombre, correo, carrera)
    VALUES('$nombre','$correo','$carrera')";

    mysqli_query($conexion, $insertar);
}

$consulta = "SELECT * FROM estudiantes";
$resultado = mysqli_query($conexion, $consulta);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Estudiantes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="container mt-5">

<h1 class="text-center">Sistema de Estudiantes</h1>

<form method="POST" class="mb-4">

    <input type="text"
       name="nombre"
       placeholder="Nombre"
       class="form-control mb-2"
       pattern="[A-Za-z ]+"
       title="Solo letras"
       required>

    <input type="email" name="correo" placeholder="Correo" class="form-control mb-2" required>

    <input type="text" name="carrera" placeholder="Carrera" class="form-control mb-2" required>

    <button type="submit" name="guardar" class="btn btn-primary">
        Guardar
    </button>

</form>

<table class="table table-bordered">

<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Correo</th>
    <th>Carrera</th>
    <th>Acciones</th>

</tr>

<?php while($fila = mysqli_fetch_assoc($resultado)){ ?>

<tr>

<td><?php echo $fila['id']; ?></td>

<td><?php echo $fila['nombre']; ?></td>

<td><?php echo $fila['correo']; ?></td>

<td><?php echo $fila['carrera']; ?></td>
<td>
<a href="eliminar.php?id=<?php echo $fila['id']; ?>" 
       class="btn btn-danger">
       Eliminar
    </a>
<a href="editar.php?id=<?php echo $fila['id']; ?>" 
   class="btn btn-warning">
   Editar
</a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>