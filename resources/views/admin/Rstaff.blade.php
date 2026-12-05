<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/admin/register-staff.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">

<div class="layout">    

@include('common.header')    

<div class="content">
    
    @include('common.sidebar')

    <div class="main-content">
        <div id="error">
            @if($errors->any())
                @foreach($errors->all() as $error)
                    <p1>{{$error}}</p1><br>
                @endforeach
            @endif 
        </div>
        <div class="welcome">New Staff Member</div>
        <div class="product-info">
            <form class="form" method="post" action="/admin/hired">
                @csrf
                <div id="f" class="label">
                    <label class="label-child" for="name">Name</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="name" placeholder=" Enter Name">
                </div>
                <div class="label">
                    <label class="label-child" for="email">Email</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="email" placeholder=" Enter Email">
                </div>
                <div class="label">
                    <label class="label-child" for="password">password</label>
                </div>
                <div class="input">
                    <input class="input-child" type="password" name="password" placeholder=" Enter Password">
                </div>
                <div class="label">
                    <label class="label-child" for="salaray">Salary</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="salaray" placeholder=" Enter Salary">
                </div>
                <div class="label">
                    <label class="label-child" for="region">Region</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="region" placeholder="Enter Region">
                </div>
                <div class="label">
                    <label class="label-child" for="role">Role</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="role" placeholder="Enter Role">
                </div>
                <div class="button">
                    <button class="button-child">Register</button>
                 </div>
                
            </form>
        </div>
        
        
    </div>
 </div>
</div>    
   
<script>
    setTimeout(function(){
        document.getElementById('error').remove();
    },3000);
</script>

    
   
    
</body>
</html>