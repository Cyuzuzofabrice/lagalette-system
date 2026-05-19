<?php
include("config/db.php");

if ($_POST) {

    $u = $_POST['username'];
    $p = md5($_POST['password']);

    $q = $conn->query("SELECT * FROM admin WHERE username='$u' AND password='$p'");

    if ($q->num_rows > 0) {

        session_start();
        $_SESSION['admin'] = $u;

        header("Location: admin/dashboard.php");
        exit();

    } else {
        $error = "Invalid login ❌";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>La Galette Admin Login</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial;
            background:#0b0b0b;
            height:100vh;

            display:flex;
            justify-content:center;
            align-items:center;

            overflow:hidden;
        }

        .bg{
            position:absolute;
            width:100%;
            height:100%;
            background:
            linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.8)),
            url('assets/login-bg.jpg');

            background-size:cover;
            background-position:center;

            filter:blur(2px);
            z-index:-1;
        }

        .login-box{

            width:420px;
            max-width:90%;

            background:rgba(20,20,20,0.92);

            border:1px solid rgba(255,255,255,0.08);

            backdrop-filter:blur(10px);

            padding:40px;

            border-radius:25px;

            box-shadow:0 10px 40px rgba(0,0,0,0.5);

            text-align:center;
        }

        .logo{
            color:#f5c16c;
            font-size:34px;
            margin-bottom:10px;
            font-weight:bold;
        }

        .sub{
            color:#bbb;
            margin-bottom:30px;
        }

        input{

            width:100%;

            padding:15px;

            margin-top:15px;

            border:none;

            outline:none;

            border-radius:12px;

            background:#222;

            color:white;

            font-size:15px;
        }

        input:focus{
            border:1px solid #f5c16c;
        }

        button{

            width:100%;

            padding:15px;

            margin-top:25px;

            border:none;

            border-radius:12px;

            background:#f5c16c;

            color:black;

            font-size:16px;

            font-weight:bold;

            cursor:pointer;

            transition:0.3s;
        }

        button:hover{
            background:white;
            transform:scale(1.02);
        }

        .error{
            background:#ff2e2e22;
            color:#ff4d4d;
            padding:12px;
            border-radius:10px;
            margin-top:20px;
        }

        .footer{
            margin-top:25px;
            color:#777;
            font-size:13px;
        }

        /* MOBILE RESPONSIVE */

        @media(max-width:768px){

            .login-box{
                padding:25px;
                border-radius:18px;
            }

            .logo{
                font-size:28px;
            }

            input{
                padding:13px;
                font-size:14px;
            }

            button{
                padding:13px;
                font-size:15px;
            }
        }

    </style>
</head>

<body>

<div class="bg"></div>

<div class="login-box">

    <div class="logo">
      La Galette
    </div>

    <div class="sub">
        Premium Restaurant Admin Panel
    </div>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Enter Username"
               required>

        <input type="password"
               name="password"
               placeholder="Enter Password"
               required>

        <button type="submit">
            Login to Dashboard
        </button>

    </form>

    <?php
    if (isset($error)) {
        echo "<div class='error'>$error</div>";
    }
    ?>

    <div class="footer">
        © 2026 La Galette Restaurant System
    </div>

</div>

</body>
</html>