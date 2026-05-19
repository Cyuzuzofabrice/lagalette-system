<?php
include("../config/db.php");

$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");

$data = [];

while($row = $result->fetch_assoc()){

    $data[] = [
        "id" => $row["id"],
        "customer_name" => $row["customer_name"],
        "phone" => $row["phone"],
        "items" => $row["items"],
        "total" => $row["total"],

        // ✅ SAFE DEFAULT (IMPORTANT FIX)
        "status" => isset($row["status"]) ? $row["status"] : "pending",

        "seen" => $row["seen"]
    ];
}

header("Content-Type: application/json");
echo json_encode($data);
?>