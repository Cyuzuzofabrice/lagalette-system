<?php
include("../config/db.php");
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Orders - La Galette</title>

    <style>
        body{
            margin:0;
            font-family:Arial;
            background:#0b0b0b;
            color:white;
        }

        h2{
            text-align:center;
            color:#f5c16c;
            margin-top:20px;
        }

        .container{
            width:95%;
            margin:auto;
            margin-top:20px;
        }

        .card{
            background:rgba(255,255,255,0.05);
            padding:15px;
            margin-bottom:15px;
            border-radius:12px;
            border:1px solid rgba(255,255,255,0.1);
        }

        .new{
            color:red;
            font-weight:bold;
        }

        .seen{
            color:lime;
            font-weight:bold;
        }

        .btn{
            padding:8px 12px;
            margin-right:10px;
            border-radius:8px;
            text-decoration:none;
            font-weight:bold;
        }

        .call{
            background:green;
            color:white;
        }

        .wa{
            background:#25D366;
            color:white;
        }
    </style>
</head>

<body>

<h2>📦 Orders Dashboard (Live)</h2>

<div class="container" id="ordersBox">

</div>

<script src="server.js"></script>

</body>
</html>