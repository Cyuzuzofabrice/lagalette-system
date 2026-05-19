<?php

$conn = new mysqli("localhost", "root", "", "lagalette");

if ($conn->connect_error) {
    die("Database connection failed");
}

?>