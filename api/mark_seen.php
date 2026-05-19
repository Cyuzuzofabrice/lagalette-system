<?php
include("../config/db.php");

$id = $_POST['id'];

$conn->query("UPDATE orders SET seen=1 WHERE id=$id");
?>