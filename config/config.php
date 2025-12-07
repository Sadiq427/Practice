<?php 

session_start();
$url = "http://localhost/property/";
$user = "root"; 
$pass =  "";
$dsn = "mysql:host=localhost;dbname=sahil_property";

$conn = new PDO($dsn, $user, $pass)OR die("Connection failed!");




?>