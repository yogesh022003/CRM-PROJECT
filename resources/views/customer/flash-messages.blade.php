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

