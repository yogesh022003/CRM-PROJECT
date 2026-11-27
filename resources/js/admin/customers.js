let data = [];
document.addEventListener('DOMContentLoaded',async function (){
    
    const response = await fetch('http://127.0.0.1:8000/all_customers',{
        method : "GET",
        headers : {
            'Accept' : 'application/json',
            'Content-Type' : 'application/json'
        }
    });

    data = await response.json();
    console.log(data);
    let output = "";
    data.forEach(c => {
              output += `<div  class="product-info">
                <div class="detail" id="id">ID : ${c.customer_id}</div>
                <div class="detail" id="name">NAME : ${c.name}</div>
                <div class="detail" id="Srole"> EMAIL : ${c.email}</div>
                <form class="detail" method="get" action="/C_profile/${c.customer_id}">
                    <button class="button" type="submit">Profile</button>
                </form>
            </div>`;
        });
    document.getElementById('loop').innerHTML = output;


}); 

// id

document.getElementById('id-input')
.addEventListener('keyup',function(event){

    let input = event.target.value;
    let output = "";
    let match = data.filter(element => element.customer_id.toString().includes(input));
    console.log(match);
    match.forEach(c => {
            output += `<div  class="product-info">
                <div class="detail" id="id">ID : ${c.customer_id}</div>
                <div class="detail" id="name">NAME : ${c.name}</div>
                <div class="detail" id="Srole"> EMAIL : ${c.email}</div>
                <form class="detail" method="get" action="/C_profile/${c.customer_id}">
                    <button class="button" type="submit">Profile</button>
                </form>
            </div>`;
    });

    document.getElementById('loop').innerHTML = output;
});

// email 

document.getElementById('email-input')
.addEventListener('keyup',function(event){

    let input = event.target.value.toLowerCase();
    let output = "";
    let match = data.filter(element => element.email.toLowerCase().includes(input));
    console.log(match);
    match.forEach(c => {
            output += `<div  class="product-info">
                <div class="detail" id="id">ID : ${c.customer_id}</div>
                <div class="detail" id="name">NAME : ${c.name}</div>
                <div class="detail" id="Srole"> EMAIL : ${c.email}</div>
                <form class="detail" method="get" action="/C_profile/${c.customer_id}">
                    <button class="button" type="submit">Profile</button>
                </form>
            </div>`;
    });

    document.getElementById('loop').innerHTML = output;
});