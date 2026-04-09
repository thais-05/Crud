<?php
$host = "sql211.infinityfree.com";
$user = "if0_41424271";
$pass = "lHYhUI0XNIeoy"; 
$db   = "if0_41424271_entrevista"; 

$conn = new MYSQLI ("$host", "$user", "$pass", "$db");
$conn->set_charset("utf8");

// Verifica conexão
if ($conn->connect_error) {
    die("Erro na conexão: ");
}

return $conn;
?>