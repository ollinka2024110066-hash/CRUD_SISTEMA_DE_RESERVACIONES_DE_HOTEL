<?php
include 'includes/database.php';

$id = $_GET['id'];

$sql = "UPDATE reservaciones SET estado='eliminado' WHERE id=$id";
$conn->query($sql);

header("Location: index.php");
?>
