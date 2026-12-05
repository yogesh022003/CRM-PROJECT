let data = [];
document.addEventListener('DOMContentLoaded',async function (){
    
    const response = await fetch('http://127.0.0.1:8000/common/stocks',{
        method : "GET",
        headers : {
            'Accept' : 'application/json',
            'Content-Type' : 'application/json'
        }
    });

    data = await response.json();
    console.log(data);
    let output = "";
    data.forEach(p => {
              output += `<div  class="product-info">
                <div class="detail" id="id">ID : ${p.product_id}</div>
                <div class="detail" id="name">NAME : ${p.name}</div>
                <div class="detail" id="Srole"> UNITS SOLD : ${p.units_sold}</div>
                <div class="detail" id="Srole"> UNITS REMAINING : ${p.units_remaining}</div>
                <form class="detail" method="post" action="/common/AddStocks/${p.product_id}">
                    <input class="range" type="number" name="quantity" placeholder=".. Quantity">
                    <button class="button" type="submit">Add Stock</button>
                </form>
            </div>`;
        });
    document.getElementById('loop').innerHTML = output;


}); 

// for id 

document.getElementById('id-input')
.addEventListener('keyup',function(event){

    let input = event.target.value;
    let output = "";
    let match = data.filter(element => element.product_id.toString().includes(input));
    console.log(match);
    match.forEach(p => {
            output += `<div  class="product-info">
                <div class="detail" id="id">ID : ${p.product_id}</div>
                <div class="detail" id="name">NAME : ${p.name}</div>
                <div class="detail" id="Srole"> UNITS SOLD : ${p.units_sold}</div>
                <div class="detail" id="Srole"> UNITS REMAINING : ${p.units_remaining}</div>
                <form class="detail" method="post" action="/common/AddStocks/${p.product_id}">
                    <input class="range" type="text" name="quantity" placeholder="..Quantity">
                    <button class="button" type="submit">Add Stock</button>
                </form>
            </div>`;
    });

    document.getElementById('loop').innerHTML = output;
});
