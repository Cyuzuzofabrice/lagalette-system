function loadOrders(){

    fetch("../api/get_orders.php")
    .then(res => res.json())
    .then(data => {

        let table = document.getElementById("ordersTable");

        table.innerHTML = "";

        data.forEach(order => {

            table.innerHTML += `
                <tr>
                    <td>${order.id}</td>
                    <td>${order.customer_name}</td>
                    <td>${order.phone}</td>
                    <td>${order.items}</td>
                    <td>${order.total} RWF</td>
                    <td>
                        ${order.seen == 0 
                            ? "<span class='new'>🔴 NEW</span>" 
                            : "<span class='seen'>🟢 SEEN</span>"
                        }
                    </td>
                </tr>
            `;
        });

    });

}

// 🔁 AUTO REFRESH EVERY 3 SECONDS
setInterval(loadOrders, 3000);

// FIRST LOAD
loadOrders();