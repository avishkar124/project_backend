<?php
$host = "localhost";
$port = "5432";
$dbname = "cybercrime_portal";
$user = "postgres";
$password = "BigSwara";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("Connection failed");
}
?>
