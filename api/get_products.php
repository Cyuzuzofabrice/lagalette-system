<?php
include("../config/db.php");

// Return JSON
header("Content-Type: application/json");

// Get products from database (latest first)
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);

$products = [];

if ($result) {

    while ($row = $result->fetch_assoc()) {

        $products[] = [
            "id" => $row["id"],
            "name" => $row["name"],
            "price" => $row["price"],
            "description" => $row["description"],
            "image" => "uploads/" . $row["image"]
        ];
    }
}

// Output JSON response
echo json_encode($products);
?>