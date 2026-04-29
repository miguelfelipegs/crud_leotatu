<?php
$host = "sql100.infinityfree.com";
$user = "if0_41710285";
$pass = "miguelfelipe21";
$db   = "if0_41710285_crudmiguel";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error());
}
?>