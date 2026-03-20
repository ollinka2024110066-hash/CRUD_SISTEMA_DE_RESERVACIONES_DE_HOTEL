<?php
include 'includes/database.php';

$busqueda = "";

if(isset($_GET['buscar'])){
    $busqueda = $_GET['buscar'];

    $sql = "SELECT * FROM reservaciones 
            WHERE estado='activo' 
            AND (
                cliente LIKE '%$busqueda%' OR
                email LIKE '%$busqueda%' OR
                telefono LIKE '%$busqueda%' OR
                habitación LIKE '%$busqueda%'
            )";
}else{
    $sql = "SELECT * FROM reservaciones WHERE estado='activo'";
}

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Sistema de Reservaciones</title>
<link rel="stylesheet" href="build/css/style.css">
</head>

<body>

<div class="contenedor">

<h2>Sistema de Reservaciones de Hotel</h2>

<br>

<div class="acciones-top">

<a href="crear.php">Crear nueva reservación</a>
<a href="eliminados.php">Ver reservaciones eliminadas</a>

</div>

<br>

<!-- BARRA BUSCADORA -->
<form method="GET">

<input 
type="text" 
name="buscar" 
placeholder="Buscar por cliente, email, teléfono o habitación..."
value="<?php echo $busqueda; ?>"
>

<button type="submit">Buscar</button>

</form>

<br><br>

<table border="1">

<tr>
<th>ID</th>
<th>Cliente</th>
<th>Email</th>
<th>Telefono</th>
<th>Habitacion</th>
<th>Entrada</th>
<th>Salida</th>
<th>Personas</th>
<th>Precio</th>
<th>Metodo Pago</th>
<th>Comentarios</th>
<th>Estado</th>
<th>Acciones</th>
</tr>

<?php while($row = $resultado->fetch_assoc()) { ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['cliente']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['telefono']; ?></td>
<td><?php echo $row['habitación']; ?></td>
<td><?php echo $row['fecha_entrada']; ?></td>
<td><?php echo $row['fecha_salida']; ?></td>
<td><?php echo $row['personas']; ?></td>
<td><?php echo $row['precio']; ?></td>
<td><?php echo $row['metodo_pago']; ?></td>
<td><?php echo $row['comentarios']; ?></td>

<td>

<?php
if(isset($row['estado']) && $row['estado'] == 'activo'){
    echo "🟢 Activo";
}else{
    echo "🔴 Eliminado";
}
?>

</td>

<td class="acciones">

<a href="editar.php?id=<?php echo $row['id']; ?>">Editar</a>
<a href="eliminar.php?id=<?php echo $row['id']; ?>">Eliminar</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>
