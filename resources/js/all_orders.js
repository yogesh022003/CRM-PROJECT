let data = [];
document.addEventListener('DOMContentLoaded',async function (){

    const response = await fetch('http://127.0.0.1:8000/common/orders',{
        method : "GET",
        headers : {
            'Accept' : 'application/json',
            'Content-Type' : 'application/json'
        }
    });

    data = await response.json();
    console.log(data);
    let output = "";
    data.forEach(element => {
        
              output += `<div  class="product-info">
                <div class="detail" id="id">ORDER ID : ${element.id}</div>
                <div class="detail" id="name">CUSTOMER ID : ${element.user_id}</div>
                <div class="detail" id="email">PRODUCT ID : ${element.product_id}</div>
                <div class="detail" id="Srole">QUANTITY : ${element.quantity}</div>
                <div class="detail" id="Srole">ORDER PLACED ON : ${element.created_at}</div>
                <form class="detail" method="get" action="/common/OrderDetails/${element.user_id}/${element.product_id}/${element.id}">
                    <button class="search-button" type="submit">Details</button>
                </form>               
            </div>`;
        });
    document.getElementById('loop').innerHTML = output;


});

// order id 

document.getElementById('order-id-input')
.addEventListener('keyup', function(event){

    let input = event.target.value;

    let match = data.filter(order => order.id.toString().includes(input));
    let output = "";
     match.forEach(element => {
             output += `<div  class="product-info">
                <div class="detail" id="id">ORDER ID : ${element.id}</div>
                <div class="detail" id="name">CUSTOMER ID : ${element.user_id}</div>
                <div class="detail" id="email">PRODUCT ID : ${element.product_id}</div>
                <div class="detail" id="Srole">QUANTITY : ${element.quantity}</div>
                <div class="detail" id="Srole">ORDER PLACED ON : ${element.created_at}</div>
                <form class="detail" method="get" action="/common/OrderDetails/${element.user_id}/${element.product_id}/${element.id}">
                    <button class="search-button" type="submit">Details</button>
                </form>
            </div>`;
        });
     document.getElementById('loop').innerHTML = output;
  
});

// customer id  

document.getElementById('customer-id-input')
.addEventListener('keyup', function(event){

    let input = event.target.value;

    let match = data.filter(order => order.user_id.toString().includes(input));
    let output = "";
     
     match.forEach(element => {
             output += `<div  class="product-info">
                <div class="detail" id="id">ORDER ID : ${element.id}</div>
                <div class="detail" id="name">CUSTOMER ID : ${element.user_id}</div>
                <div class="detail" id="email">PRODUCT ID : ${element.product_id}</div>
                <div class="detail" id="Srole">QUANTITY : ${element.quantity}</div>
                <div class="detail" id="Srole">ORDER PLACED ON : ${element.created_at}</div>
                <form class="detail" method="get" action="/common/OrderDetails/${element.user_id}/${element.product_id}/${element.id}">
                    <button class="search-button" type="submit">Details</button>
                </form>
            </div>`;
        });
     document.getElementById('loop').innerHTML = output;
  
});