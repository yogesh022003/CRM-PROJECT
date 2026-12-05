<style>
    .header{
    display: flex;
    align-items: center;
    justify-content: space-between;
    background-color: #1B2235;
    height: 85px;
    color: whitesmoke;
    position: fixed;
    width: 100%;
}


.popup{
    display: flex;
    align-items: center;
    justify-content: center;
    
    width: 50%;
    font-size: 25px;
    color: white;
}

.profile{
    display: flex;
}


.profile-logo{
    
    height:50px;
    width: 70px;
    transform: scale(0.9);
    transition: opacity , 0.3s;
    
}

.profile-button{
    background-color: #1B2235;
    border-style: none;
}

.profile-logo:hover{
    opacity: 0.5;
    cursor: pointer;
}

</style>

<div class="header">
    <div style="margin-left: 20px; font-size:30px">
        WELCOME TO MY CRM SYSTEM
    </div>
    <div id="msg" class="popup">
          
        @if(session('cancel'))
            {{session('cancel')}}
            <script>
                setTimeout(function(){
                    document.getElementById('msg').remove();
                },5000);
            </script>
        @endif

        @if(session('deposite'))
            {{session('deposite')}}
            <script>
                setTimeout(function(){
                    document.getElementById('msg').remove();
                },5000);
            </script>
        @endif

        @if(session('done'))
            {{session('done')}}
            <script>
                setTimeout(function(){
                    document.getElementById('msg').remove();
                },5000);    
            </script>
        @endif

        @if(session('success'))
            {{session('success')}}
            <script>
                setTimeout(function(){
                    document.getElementById('msg').remove();
                },5000);
            </script>
        @endif

        @if(session('failed'))
            {{session('failed')}}
            <script>
                setTimeout(function(){
                    document.getElementById('msg').remove();
                },5000);
            </script>
        @endif

    </div>

    <form class="profile" method="get"  action="/profile/{{session('customer')['id']}}" >
        <button class="profile-button">
            <img class="profile-logo" src="/images/profile-logo-1.png">
        </button>
    </form>

</div>