<?php
include 'includes/database.php';

$id = $_GET['id'];

$sql = "UPDATE reservaciones SET estado='activo' WHERE id=$id";
$conn->query($sql);

header("Location: eliminados.php");
?>
