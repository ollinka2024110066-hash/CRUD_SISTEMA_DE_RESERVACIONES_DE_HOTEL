<?php 
include 'includes/database.php'; 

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

$sql="INSERT INTO reservaciones (cliente,email,telefono,habitación,fecha_entrada,fecha_salida,personas,precio,metodo_pago,comentarios) 
VALUES ('$cliente','$email','$telefono','$habitacion','$fecha_entrada','$fecha_salida','$personas','$precio','$metodo_pago','$comentarios')";

$conn->query($sql);

header("Location:index.php");

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Nueva Reservación</title>
<link rel="stylesheet" href="build/css/style.css">

</head>

<body>

<div class="contenedor">

<h2>Crear Nueva Reservación</h2>

<a class="volver" href="index.php">⬅ Volver al inicio</a>

<form method="POST" onsubmit="return validarFormulario()">

<label>Cliente</label>
<input type="text" id="cliente" name="cliente" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Telefono</label>
<input type="tel" name="telefono" pattern="[0-9]{10}" title="El teléfono debe tener 10 números">

<label>Habitación (1 - 100)</label>
<input type="number" id="habitacion" name="habitacion" min="1" max="100" required>

<label>Fecha Entrada</label>
<input type="date" name="fecha_entrada">

<label>Fecha Salida</label>
<input type="date" name="fecha_salida">

<label>Personas</label>
<input type="number" name="personas" min="1" max="10" required>

<label>Precio</label>
<input type="number" name="precio" min="0">

<label>Metodo de Pago</label>
<input type="text" name="metodo_pago">

<label>Comentarios (máx 50 caracteres)</label>
<textarea id="comentarios" name="comentarios" maxlength="50" oninput="contarCaracteres()"></textarea>

<small id="contador">0 / 50</small>

<button type="submit">Guardar Reservación</button>

</form>

</div>

<script>

function validarFormulario(){

let nombre = document.getElementById("cliente").value;

let regex = /^[A-Za-z\s]+$/;

if(!regex.test(nombre)){
alert("El nombre solo debe contener letras");
return false;
}

let habitacion = document.getElementById("habitacion").value;

if(habitacion < 1 || habitacion > 100){
alert("Solo existen habitaciones del 1 al 100");
return false;
}

return true;

}

function contarCaracteres(){

let texto = document.getElementById("comentarios").value;
let contador = document.getElementById("contador");

contador.textContent = texto.length + " / 50";

}

</script>

</body>

</html>

