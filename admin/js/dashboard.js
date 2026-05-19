function loadOrders(){

    fetch("../api/get_orders.php")
    .then(res => res.json())
    .then(data => {

        console.log("ORDERS:", data); // 🔥 DEBUG

        let box = document.getElementById("ordersBox");
        let notify = document.getElementById("notifyCount");

        if(!box){
            console.log("ERROR: ordersBox not found");
            return;
        }

        box.innerHTML = "";

        data.forEach(order => {

            box.innerHTML += `
                <div style="background:#222;padding:10px;margin:10px;border-radius:10px;">
                    <h3>${order.customer_name}</h3>
                    <p>📞 ${order.phone}</p>
                    <p>🍔 ${order.items}</p>
                    <b>${order.total} RWF</b>
                </div>
            `;
        });

        notify.innerText = data.length;

    })
    .catch(err => {
        console.log("FETCH ERROR:", err);
    });
}
box.innerHTML += `
<div class="card">

    <h3>${order.customer_name}</h3>

    <p>📞 ${order.phone}</p>

    <p>🍔 ${order.items}</p>

    <b>${order.total} RWF</b>

</div>
`;

loadOrders();
setInterval(loadOrders, 3000);