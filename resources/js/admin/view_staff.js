
let data = [];
document.addEventListener('DOMContentLoaded',async function (){

    const response = await fetch('http://127.0.0.1:8000/admin/staff',{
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
                <div class="detail" id="id">ID : ${element.id}</div>
                <div class="detail" id="name">NAME : ${element.name}</div>
                <div class="detail" id="email">EMAIL : ${element.email}</div>
                <div class="detail" id="Srole">ROLE : ${element.role}</div>
                <div class="detail" id="Srole"> REGION : ${element.region}</div>
                <div class="detail" id="Srole"> SALARY : ${element.salaray}</div>
                <div class="detail" id="Srole"> JOINED ON : ${element.created_at}</div>
                <form class="detail" method="get" action="/fire/${element.id}">
                    <button class="button" type="submit">FIRE</button>
                </form>
            </div>`;
        });
    document.getElementById('loop').innerHTML = output;


}); 

//name

document.getElementById('name-input')
.addEventListener('keyup', function(event){

    let input = event.target.value.toLowerCase();

    let match = data.filter(staff => staff.name.toLowerCase().includes(input));
    let output = "";
     match.forEach(element => {
              output += `<div  class="product-info">
                <div class="detail" id="id">ID : ${element.id}</div>
                <div class="detail" id="name">NAME : ${element.name}</div>
                <div class="detail" id="email">EMAIL : ${element.email}</div>
                <div class="detail" id="Srole">ROLE : ${element.role}</div>
                <div class="detail" id="Srole"> REGION : ${element.region}</div>
                <div class="detail" id="Srole"> SALARY : ${element.salaray}</div>
                <div class="detail" id="Srole"> JOINED ON : ${element.created_at}</div>
                <form class="detail" method="get" action="/fire/${element.id}">
                    <button class="button" type="submit">FIRE</button>
                </form>
            </div>`;
        });
     document.getElementById('loop').innerHTML = output;
  
});


// region 
document.getElementById('region-input')
.addEventListener('keyup', function(event){

    let input = event.target.value.toLowerCase();

    let match = data.filter(staff => staff.region.toLowerCase().includes(input));
    let output = "";
     match.forEach(element => {
              output += `<div  class="product-info">
                <div class="detail" id="id">ID : ${element.id}</div>
                <div class="detail" id="name">NAME : ${element.name}</div>
                <div class="detail" id="email">EMAIL : ${element.email}</div>
                <div class="detail" id="Srole">ROLE : ${element.role}</div>
                <div class="detail" id="Srole"> REGION : ${element.region}</div>
                <div class="detail" id="Srole"> SALARY : ${element.salaray}</div>
                <div class="detail" id="Srole"> JOINED ON : ${element.created_at}</div>
                <form class="detail" method="get" action="/fire/${element.id}">
                    <button class="button" type="submit">FIRE</button>
                </form>
            </div>`;
        });
     document.getElementById('loop').innerHTML = output;
  
});



    
    

