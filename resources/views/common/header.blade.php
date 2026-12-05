<style>
    .header{
    display: flex;
    align-items: center;
    background-color: #1B2235;
    position: fixed;
    height: 60px;
    color: whitesmoke;
    width: 100%;
    
}
</style>
    
    
<div class="header">
    @if(Auth::user()->role == 'staff')
    <div class="header">
        <div style="margin-left: 20px; font-size:30px">
           Staff Panel
        </div>
    </div>
    @endif
    @if(Auth::user()->role == 'admin')
    <div class="header">
        <div style="margin-left: 20px; font-size:30px">
           Admin Panel
        </div>
    </div>
    @endif
    <div id="msg" class="popup">
        @if(session('fired'))
            {{session('fired')}}
        <script>
        setTimeout(function(){
            document.getElementById('msg').remove();
        },5000);
        </script>
        @endif
        @if(session('removed'))
            {{session('removed')}}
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
        @if(session('registered'))
            {{session('registered')}}
            <script>
        setTimeout(function(){
            document.getElementById('msg').remove();
        },5000);
            </script>
        @endif
        @if(session('added'))
            {{session('added')}}
            <script>
        setTimeout(function(){
            document.getElementById('msg').remove();
        },5000);
            </script>
        @endif
    </div>
</div>

