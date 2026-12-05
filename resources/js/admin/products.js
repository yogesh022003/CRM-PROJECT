let data = [];
document.addEventListener('DOMContentLoaded',async function (){
    
    const response = await fetch('http://127.0.0.1:8000/admin/products',{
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
                <div class="detail" id="email">DESCRIPTION : ${p.description}</div>
                <div class="detail" id="Srole">CP : ${p.CP}</div>
                <div class="detail" id="Srole"> SP : ${p.SP}</div>
                <div class="detail" id="Srole"> UNITS SOLD : ${p.units_sold}</div>
                <div class="detail" id="Srole"> UNITS REMAINING : ${p.units_remaining}</div>
                <div class="detail" id="Srole"> PROFIT TILL NOW : ₹ ${((p.SP)-(p.CP))*(p.units_sold)}</div>
                <form class="detail" method="get" action="http://127.0.0.1:8000/removeProducts/${p.product_id}">
                    <button class="button" onclick="return confirm('do u want to remove this product')">remove this product</button>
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
                <div class="detail" id="email">DESCRIPTION : ${p.description}</div>
                <div class="detail" id="Srole">CP : ${p.CP}</div>
                <div class="detail" id="Srole"> SP : ${p.SP}</div>
                <div class="detail" id="Srole"> UNITS SOLD : ${p.units_sold}</div>
                <div class="detail" id="Srole"> UNITS REMAINING : ${p.units_remaining}</div>
                <div class="detail" id="Srole"> PROFIT TILL NOW : ₹ ${((p.SP)-(p.CP))*(p.units_sold)}</div>
                <form class="detail" method="get" action="http://127.0.0.1:8000/removeProducts/${p.product_id}">
                    <button class="button" onclick="return confirm('do u want to remove this product')">remove this product</button>
                </form>
            </div>`;
    });

    document.getElementById('loop').innerHTML = output;
});

// for name

document.getElementById('name-input')
.addEventListener('keyup',function(event){

    let input = event.target.value.toLowerCase();
    let output = "";
    let match = data.filter(element => element.name.toLowerCase().includes(input));
    console.log(match);
    match.forEach(p => {
            output += `<div  class="product-info">
                <div class="detail" id="id">ID : ${p.product_id}</div>
                <div class="detail" id="name">NAME : ${p.name}</div>
                <div class="detail" id="email">DESCRIPTION : ${p.description}</div>
                <div class="detail" id="Srole">CP : ${p.CP}</div>
                <div class="detail" id="Srole"> SP : ${p.SP}</div>
                <div class="detail" id="Srole"> UNITS SOLD : ${p.units_sold}</div>
                <div class="detail" id="Srole"> UNITS REMAINING : ${p.units_remaining}</div>
                <div class="detail" id="Srole"> PROFIT TILL NOW : ₹ ${((p.SP)-(p.CP))*(p.units_sold)}</div>
                <form class="detail" method="get" action="http://127.0.0.1:8000/removeProducts/${p.product_id}">
                    <button class="button" onclick="return confirm('do u want to remove this product')">remove this product</button>
                </form>
            </div>`;
    });

    document.getElementById('loop').innerHTML = output;
});