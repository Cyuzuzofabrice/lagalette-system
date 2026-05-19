<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - La Galette</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:'Inter',sans-serif;
    background:#0f0f10;
    color:white;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 20px;
    background:#151516;
    border-bottom:1px solid #2b2b2b;
    position:sticky;
    top:0;
}

.logo{
    font-weight:700;
    color:#ffb347;
}

.badge{
    background:#ff3b30;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
}

/* TABLE */
.container{
    padding:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#1a1a1c;
    border-radius:12px;
    overflow:hidden;
}

th, td{
    padding:14px;
    text-align:left;
    border-bottom:1px solid #2a2a2a;
    font-size:14px;
}

th{
    background:#1f1f22;
    color:#ffb347;
}

/* STATUS */
.status{
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

.pending{background:#ff3b30;}
.approved{background:#34c759;}

/* BUTTONS */
.btn{
    padding:6px 10px;
    border-radius:8px;
    text-decoration:none;
    font-size:12px;
    margin-right:5px;
    display:inline-block;
    font-weight:600;
}

.call{background:#34c759;color:white;}
.wa{background:#25D366;color:white;}
.approve{background:#ffb347;color:black;}
.pendingBtn{background:#ff9500;color:white;}

/* MOBILE */
@media(max-width:768px){
    table, thead, tbody, th, td, tr{
        display:block;
    }

    th{display:none;}

    td{
        padding:10px;
        border-bottom:1px solid #2a2a2a;
    }
}

</style>
</head>

<body>

<div class="header">
    <div class="logo">🍔 La Galette Admin</div>
    <div class="badge" id="notifyCount">0</div>
</div>

<div class="container">

<table>
    <thead>
        <tr>
            <th>Customer</th>
            <th>Phone</th>
            <th>Order</th>
            <th>Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="ordersBox">
        <tr><td colspan="6">Loading orders...</td></tr>
    </tbody>

</table>

</div>

<script>

// 🔥 LOAD ORDERS LIVE
function loadOrders(){

fetch("../api/get_orders.php")
.then(res => res.json())
.then(data => {

    let box = document.getElementById("ordersBox");
    let notify = document.getElementById("notifyCount");

    box.innerHTML = "";

    let newOrders = 0;

    data.forEach(order => {

        if(order.seen == 0){
            newOrders++;
        }

        // 📱 CLEAN PHONE
        let cleanPhone = order.phone.replace(/[^0-9]/g,'');
        if(cleanPhone.startsWith("0")){
            cleanPhone = "250" + cleanPhone.substring(1);
        }

        // 💬 WHATSAPP MESSAGE
        let message = `Hello ${order.customer_name}, your order (${order.items}) has been received at La Galette 🍔🍕. Total: ${order.total} RWF.`;

        let waLink = `https://wa.me/${cleanPhone}?text=${encodeURIComponent(message)}`;

        box.innerHTML += `
        <tr>

            <td><b>${order.customer_name}</b></td>
            <td>${order.phone}</td>
            <td>${order.items}</td>
            <td>${order.total} RWF</td>

            <td>
                <span class="status ${order.status}">
                    ${order.status}
                </span>
            </td>

            <td>

                <a class="btn call" href="tel:${order.phone}">
                    📞 Call
                </a>

                <a class="btn wa" href="${waLink}" target="_blank">
                    💬 WhatsApp
                </a>

                <a class="btn approve" href="../api/update_status.php?id=${order.id}&status=approved">
                    ✔ Approve
                </a>

                <a class="btn pendingBtn" href="../api/update_status.php?id=${order.id}&status=pending">
                    ⏳ Pending
                </a>

            </td>

        </tr>
        `;
    });

    notify.innerText = newOrders;

});

}

setInterval(loadOrders,3000);
loadOrders();

</script>

</body>
</html>