<?php

$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "users_db";
$port = 3307;

$conn = new mysqli("$host:$port", "root", "", "users_db");

if ($conn->connect_error){
    die("Connection failed: ". $conn->connect_error);
}

?>