let data = [];
document.addEventListener('DOMContentLoaded',async function (){

    const response = await fetch('http://127.0.0.1:8000/purchase',{
        method : "GET",
        headers : {
            'Accept' : 'application/json',
            'Content-Type' : 'application/json'
        }
    });

    data = await response.json();
    console.log(data);
    const cid = Number(document.getElementById('cid').textContent.trim());
    let output = "";
    data.forEach(element => {
              output += `<div  class="product-info">
                <div class="detail" id="id">PRODUCT ID : ${element.product_id}</div>
                <div class="detail" id="name">NAME : ${element.name}</div>
                <div class="detail" id="email">DESCRIPTION : ${element.description}</div>
                <div class="detail" id="Srole">PRICE : ${element.SP}</div>
                
                <form class="detail" method="post" action="/product/order/${element.product_id}/${cid}">
                    <input class="range" type="text" name="quantity" placeholder="..Quantity">
                    <button class="search-button" type="submit" onclick="return confirm('Confirm the purchase')">Buy</button>
                </form>
            </div>`;
        });
    document.getElementById('loop').innerHTML = output;
}); 

//name search 

document.getElementById('product-name')
.addEventListener('keyup', function(event){

    let input = event.target.value.toLowerCase();

    let match = data.filter(product => product.name.toLowerCase().includes(input));
    let output = "";
     match.forEach(element => {
              output += `<div  class="product-info">
                <div class="detail" id="id">PRODUCT ID : ${element.product_id}</div>
                <div class="detail" id="name">NAME : ${element.name}</div>
                <div class="detail" id="email">DESCRIPTION : ${element.description}</div>
                <div class="detail" id="Srole">PRICE : ${element.SP}</div>
                
                <form class="detail" method="post" action="/product/order/${element.product_id}/${cid}">
                    <input class="range" type="text" name="quantity" placeholder="..Quantity">
                    <button class="search-button" type="submit" onclick="return confirm('Confirm the purchase')">Buy</button>
                </form>
            </div>`;
        });
     document.getElementById('loop').innerHTML = output;
  
});

//range 

document.getElementById('range').addEventListener('submit',async function (event){
    event.preventDefault();
    const formdata = new FormData(this);
    const response2 = await fetch('http://127.0.0.1:8000/range',{
        method : "POST",
        body : JSON.stringify(Object.fromEntries(formdata)),
        headers : {
            'Accept' : 'application/json',
            'Content-Type' : 'application/json'
        }
    });

    const Data = await response2.json();
    
    const cid = Number(document.getElementById('cid').textContent.trim());
    let output = "";
    console.log(Data);
    Data.forEach(element => {
              output += `<div  class="product-info">
                <div class="detail" id="id">PRODUCT ID : ${element.product_id}</div>
                <div class="detail" id="name">NAME : ${element.name}</div>
                <div class="detail" id="email">DESCRIPTION : ${element.description}</div>
                <div class="detail" id="Srole">PRICE : ${element.SP}</div>
                
                <form class="detail" method="post" action="/product/order/${element.product_id}/${cid}">
                    <input class="range" type="text" name="quantity" placeholder="..Quantity">
                    <button class="search-button" type="submit" onclick="return confirm('Confirm the purchase')">Buy</button>
                </form>
            </div>`;
        });
    document.getElementById('loop').innerHTML = "";
    document.getElementById('loop').innerHTML = output;
    
}); 
