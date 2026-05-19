<!DOCTYPE html>
<html>
<head>
    <title>La Galette Restaurant</title>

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
            color:white;
        }

        /* NAVBAR */
        .nav{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:15px 30px;
            background:#111;
            position:sticky;
            top:0;
            z-index:1000;
            border-bottom:2px solid #f5c16c;
        }

        .logo{
            color:#f5c16c;
            font-size:22px;
            font-weight:bold;
        }

        .nav a{
            color:white;
            text-decoration:none;
            margin-left:20px;
            font-size:15px;
        }

        .nav a:hover{
            color:#f5c16c;
        }

        /* HERO */
        .hero{
            height:90vh;
            background:
            linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.8)),
            url('assets/hero.jpg');

            background-size:cover;
            background-position:center;

            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:20px;
        }

        .hero h1{
            font-size:55px;
            color:#f5c16c;
        }

        .hero p{
            margin-top:15px;
            font-size:18px;
            max-width:600px;
            color:#ddd;
            line-height:1.6;
        }

        .btn{
            margin-top:25px;
            padding:14px 30px;
            background:#f5c16c;
            color:black;
            text-decoration:none;
            border-radius:10px;
            font-weight:bold;
            transition:0.3s;
        }

        .btn:hover{
            background:white;
        }

        /* SECTIONS */
        .section{
            padding:50px 20px;
            text-align:center;
        }

        .section h2{
            color:#f5c16c;
            margin-bottom:20px;
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;
            margin-top:30px;
        }

        .card{
            background:#161616;
            padding:20px;
            border-radius:15px;
            border:1px solid rgba(255,255,255,0.1);
        }

        .card h3{
            color:#f5c16c;
            margin-bottom:10px;
        }

        .card p{
            color:#bbb;
            font-size:14px;
        }

        /* FOOTER */
        .footer{
            text-align:center;
            padding:30px;
            color:#777;
            border-top:1px solid #222;
        }

        /* MOBILE */
        @media(max-width:768px){

            .hero h1{
                font-size:32px;
            }

            .nav{
                flex-direction:column;
            }

            .nav a{
                margin:10px 0;
            }
        }

    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="nav">

    <div class="logo"> La Galette</div>

    <div>
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
    </div>

</div>

<!-- HERO -->
<div class="hero">

    <h1>Fresh Food, Fast Service</h1>

    <p>
        Welcome to La Galette Restaurant. We serve premium pizza,
        fried chicken, rolex wraps and fresh meals delivered fast and hot.
    </p>

    <a class="btn" href="shop.php">
        Order Now
    </a>

</div>

<!-- FEATURES -->
<div class="section">

    <h2>Why Choose Us?</h2>

    <div class="grid">

        <div class="card">
            <h3>🍕 Fresh Food</h3>
            <p>All meals are prepared fresh daily with quality ingredients.</p>
        </div>

        <div class="card">
            <h3> Fast Delivery</h3>
            <p>Quick service and fast order processing in minutes.</p>
        </div>

        <div class="card">
            <h3>📞 Easy Ordering</h3>
            <p>Order with your phone number and we contact you instantly.</p>
        </div>

    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    © 2026 La Galette Restaurant. All rights reserved.
</div>

</body>
</html>