<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/admin-staff/complaint.css')
    @vite('resources/js/complaint.js')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">

@include('common.header')

<div class="content">
    
    @include('common.sidebar')

    <div class="main-content">
        <div class="welcome">COMPLAINTS !</div>
        <div class="filter">
                <form id="region"  >
                @csrf
                    <label class="search-label" for="name"> Complaint No </label>
                    <input id="complaint-no-input" class="search-input" type="number" name="name" placeholder="..complaint no">
                    
                </form>
            </div>
            
        <div id="loop">

        </div>
    </div>

</div>    
</body>
</html>