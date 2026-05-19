<!DOCTYPE html>
<html>
<head>
    <title>La Galette Menu</title>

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

        .header{
            background:#111;
            padding:20px;
            text-align:center;
            border-bottom:2px solid #f5c16c;
            position:sticky;
            top:0;
            z-index:999;
        }

        .header h1{
            color:#f5c16c;
            font-size:32px;
        }

        .header p{
            color:#ccc;
            margin-top:5px;
        }

        .container{
            width:95%;
            margin:auto;
            padding:20px 0;

            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:20px;
        }

        .card{
            background:#161616;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.5);
            transition:0.3s;
            border:1px solid rgba(255,255,255,0.08);
        }

        .card:hover{
            transform:translateY(-5px);
            border-color:#f5c16c;
        }

        .card img{
            width:100%;
            height:220px;
            object-fit:cover;
        }

        .content{
            padding:20px;
        }

        .content h2{
            color:#f5c16c;
            margin-bottom:10px;
        }

        .price{
            font-size:22px;
            font-weight:bold;
            margin:10px 0;
        }

        .desc{
            color:#bbb;
            margin-bottom:15px;
            line-height:1.5;
        }

        input{
            width:100%;
            padding:12px;
            margin-top:10px;
            border:none;
            border-radius:10px;
            background:#222;
            color:white;
            font-size:15px;
        }

        .btn{
            width:100%;
            padding:14px;
            margin-top:15px;
            border:none;
            border-radius:12px;
            background:#f5c16c;
            color:black;
            font-weight:bold;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
        }

        .btn:hover{
            background:white;
        }

        .footer{
            text-align:center;
            padding:30px;
            color:#999;
        }

        @media(max-width:768px){

            .header h1{
                font-size:24px;
            }

            .container{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>

<body>

<div class="header">
    <h1>La Galette</h1>
    <p>Premium Fast Food Experience</p>
</div>

<div class="container">

    <!-- PIZZA -->
    <div class="card">
        <img src="assets/pizza.jpg">

        <div class="content">
            <h2>Pizza Margherita</h2>

            <p class="desc">
                Fresh cheese pizza with premium toppings and delicious crust.
            </p>

            <div class="price">8,000 RWF</div>

            <form method="POST" action="api/add_order.php">

                <input type="hidden" name="product" value="Pizza Margherita">
                <input type="hidden" name="price" value="8000">

                <input type="text" name="customer" placeholder="Your Name" required>

                <input type="text" name="phone" placeholder="Phone Number" required>

                <button class="btn" type="submit">
                    Place Order
                </button>

            </form>
        </div>
    </div>


    <!-- CHICKEN -->
    <div class="card">
        <img src="assets/chicken.jpg">

        <div class="content">
            <h2>Fried Chicken</h2>

            <p class="desc">
                Crispy golden fried chicken served hot and fresh every day.
            </p>

            <div class="price">6,500 RWF</div>

            <form method="POST" action="api/add_order.php">

                <input type="hidden" name="product" value="Fried Chicken">
                <input type="hidden" name="price" value="6500">

                <input type="text" name="customer" placeholder="Your Name" required>

                <input type="text" name="phone" placeholder="Phone Number" required>

                <button class="btn" type="submit">
                    Place Order
                </button>

            </form>
        </div>
    </div>


    <!-- ROLEX -->
    <div class="card">
        <img src="assets/rolex.jpg">

        <div class="content">
            <h2>Rolex Wrap</h2>

            <p class="desc">
                Delicious chapati wrap with eggs, vegetables and spicy sauce.
            </p>

            <div class="price">3,500 RWF</div>

            <form method="POST" action="api/add_order.php">

                <input type="hidden" name="product" value="Rolex Wrap">
                <input type="hidden" name="price" value="3500">

                <input type="text" name="customer" placeholder="Your Name" required>

                <input type="text" name="phone" placeholder="Phone Number" required>

                <button class="btn" type="submit">
                    Place Order
                </button>

            </form>
        </div>
    </div>

</div>

<div class="footer">
    © 2026 La Galette Fast Food Restaurant
</div>

</body>
</html>