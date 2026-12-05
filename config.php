<?php
// shared setup for every page
session_start();

$conn = new mysqli("localhost", "root", "", "gamerack");

if($conn->connect_error){
    die("Failed to connect to DB: " . $conn->connect_error);
}
?>