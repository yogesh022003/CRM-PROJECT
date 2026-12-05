let data = [];
document.addEventListener('DOMContentLoaded',async function (){

    const response = await fetch('http://127.0.0.1:8000/common/complaints',{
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
                <div class="detail" id="id">COMPLAINT NO : ${element.complaint_no}</div>
                <div class="detail" id="name">CUSTOMER ID : ${element.user_id}</div>
                <div class="detail" id="email">PRODUCT ID : ${element.product_id}</div>
                <div class="detail" id="Srole">ISSUE : ${element.body}</div>
                <div class="detail" id="Srole">REGISTERED ON : ${element.created_at}</div>
            </div>`;
        });
    document.getElementById('loop').innerHTML = output;


});

document.getElementById('complaint-no-input')
.addEventListener('keyup', function(event){

    let input = event.target.value;

    let match = data.filter(complaint => complaint.complaint_no.toString().includes(input));
    let output = "";
     match.forEach(element => {
             output += `<div  class="product-info">
                <div class="detail" id="id">COMPLAINT NO : ${element.complaint_no}</div>
                <div class="detail" id="name">CUSTOMER ID : ${element.user_id}</div>
                <div class="detail" id="email">PRODUCT ID : ${element.product_id}</div>
                <div class="detail" id="Srole">ISSUE : ${element.body}</div>
                <div class="detail" id="Srole">REGISTERED ON : ${element.created_at}</div>
            </div>`;
        });
     document.getElementById('loop').innerHTML = output;
  
});
