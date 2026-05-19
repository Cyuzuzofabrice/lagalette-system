<?php
include("../config/db.php");

// HANDLE FORM SUBMISSION
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // IMAGE UPLOAD
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $folder = "../uploads/" . basename($image);

    // MOVE IMAGE TO UPLOAD FOLDER
    if (move_uploaded_file($tmp, $folder)) {

        // INSERT INTO DATABASE
        $sql = "INSERT INTO products (name, price, description, image)
                VALUES ('$name', '$price', '$description', '$image')";

        if ($conn->query($sql)) {
            $success = "Product added successfully ✔";
        } else {
            $error = "Database error ❌";
        }

    } else {
        $error = "Image upload failed ❌";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - La Galette Admin</title>

    <style>
        body{
            background:#0b0b0b;
            color:#fff;
            font-family:Arial;
        }

        .container{
            width:400px;
            margin:80px auto;
            background:rgba(255,255,255,0.05);
            padding:20px;
            border-radius:12px;
        }

        input, textarea{
            width:100%;
            padding:10px;
            margin-top:10px;
            border:none;
            border-radius:8px;
        }

        button{
            width:100%;
            padding:12px;
            margin-top:15px;
            background:#f5c16c;
            border:none;
            border-radius:30px;
            cursor:pointer;
            font-weight:bold;
        }

        h2{
            text-align:center;
            color:#f5c16c;
        }

        .msg{
            text-align:center;
            margin-top:10px;
        }

        .success{ color:lightgreen; }
        .error{ color:red; }
    </style>
</head>

<body>

<div class="container">

    <h2>Add Product</h2>

    <?php if(isset($success)) echo "<p class='msg success'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p class='msg error'>$error</p>"; ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="name" placeholder="Product Name" required>

        <input type="number" name="price" placeholder="Price (RWF)" required>

        <textarea name="description" placeholder="Product Description" required></textarea>

        <input type="file" name="image" required>

        <button type="submit" name="submit">Add Product</button>

    </form>

</div>

</body>
</html>