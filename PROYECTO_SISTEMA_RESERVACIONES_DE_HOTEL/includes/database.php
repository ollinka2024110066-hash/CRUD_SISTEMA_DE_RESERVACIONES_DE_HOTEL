<?php

$host = "localhost";
$user = "root";
$password = "";
$db = "hotel";

$conn = new mysqli($host, $user, $password, $db);

if($conn->connect_error){
    die("Error de conexión: " . $conn->connect_error);
}

?>
