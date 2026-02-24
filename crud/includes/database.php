<?php
$db = mysqli_connect('127.0.0.1', 'root', '', 'crud', 3307);

if(!$db) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>