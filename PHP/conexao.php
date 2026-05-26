<?php 
$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "entrevista"; 

$conn = new MYSQLI ("$host", "$user", "$pass", "$db");
$conn->set_charset("utf8");

// Verifica conexão
if ($conn->connect_error) {
    die("Erro na conexão: ");
}

return $conn;
?> 