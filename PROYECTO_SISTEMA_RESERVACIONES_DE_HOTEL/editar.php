<?php
include 'includes/database.php';

$id = $_GET['id'];

$sql = "SELECT * FROM reservaciones WHERE id=$id";
$resultado = $conn->query($sql);
$row = $resultado->fetch_assoc();

if($_POST){

$cliente=$_POST['cliente'];
$email=$_POST['email'];
$telefono=$_POST['telefono'];
$habitacion=$_POST['habitacion'];
$fecha_entrada=$_POST['fecha_entrada'];
$fecha_salida=$_POST['fecha_salida'];
$personas=$_POST['personas'];
$precio=$_POST['precio'];
$metodo_pago=$_POST['metodo_pago'];
$comentarios=$_POST['comentarios'];

$sql="UPDATE reservaciones SET
cliente='$cliente',
email='$email',
telefono='$telefono',
`habitación`='$habitacion',
fecha_entrada='$fecha_entrada',
fecha_salida='$fecha_salida',
personas='$personas',
precio='$precio',
metodo_pago='$metodo_pago',
comentarios='$comentarios'

WHERE id=$id";

$conn->query($sql);

header("Location:index.php");

}
?>

<!DOCTYPE html>
<html>

<head>
<title>Editar Reservación</title>
<link rel="stylesheet" href="build/css/style.css">
</head>

<body>

<div class="contenedor">

<h2>Editar Reservación</h2>

<a class="volver" href="index.php">⬅ Volver al inicio</a>

<form method="POST">

<label>Cliente</label>
<input type="text" name="cliente" value="<?php echo $row['cliente']; ?>" required>

<label>Email</label>
<input type="email" name="email" value="<?php echo $row['email']; ?>">

<label>Telefono</label>
<input type="text" name="telefono" value="<?php echo $row['telefono']; ?>">

<label>Habitacion (1 - 100)</label>
<input type="number" name="habitacion" min="1" max="100" value="<?php echo $row['habitación']; ?>" required>

<label>Fecha Entrada</label>
<input type="date" name="fecha_entrada" value="<?php echo $row['fecha_entrada']; ?>">

<label>Fecha Salida</label>
<input type="date" name="fecha_salida" value="<?php echo $row['fecha_salida']; ?>">

<label>Personas</label>
<input type="number" name="personas" min="1" value="<?php echo $row['personas']; ?>">

<label>Precio</label>
<input type="number" name="precio" min="0" value="<?php echo $row['precio']; ?>">

<label>Metodo de Pago</label>
<input type="text" name="metodo_pago" value="<?php echo $row['metodo_pago']; ?>">

<label>Comentarios (máx 50 caracteres)</label>
<textarea name="comentarios" maxlength="50" id="comentarios"><?php echo $row['comentarios']; ?></textarea>

<p id="contador">0 / 50</p>

<button type="submit">Actualizar Reservación</button>

</form>

</div>

<script>

let textarea = document.getElementById("comentarios");
let contador = document.getElementById("contador");

textarea.addEventListener("input", function(){

let longitud = textarea.value.length;

contador.textContent = longitud + " / 50";

});

</script>

</body>
</html>
