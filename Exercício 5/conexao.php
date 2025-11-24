<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "agenda";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $coon->connect_error);

}
?>