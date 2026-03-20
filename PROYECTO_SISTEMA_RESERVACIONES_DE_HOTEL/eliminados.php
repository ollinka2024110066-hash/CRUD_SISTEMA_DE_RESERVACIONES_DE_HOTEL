<?php 
include 'includes/database.php';

$sql = "SELECT * FROM reservaciones WHERE estado='eliminado'";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
<title>Reservaciones Eliminadas</title>
<link rel="stylesheet" href="build/css/style.css">
</head>

<body>

<div class="contenedor">

<h2>Reservaciones Eliminadas</h2>

<a class="volver" href="index.php">⬅ Volver al inicio</a>

<table>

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
<th>Accion</th>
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

<td>🔴 Eliminado</td>

<td class="acciones">
<a href="recuperar.php?id=<?php echo $row['id']; ?>">🔄 Recuperar</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>
