<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/admin/register-staff.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add staff · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace crm-theme-form crm-theme-registration">

<div class="layout">    

@include('common.header', ['pageLabel' => 'Add staff'])

<div class="content">
    
    @include('common.sidebar', ['showWorkspaceBrand' => true])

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
                <div class="crm-registration-field">
                    <label class="label-child" for="name">Name</label>
                    <input id="name" class="input-child" type="text" name="name" placeholder=" Enter Name">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="email">Email</label>
                    <input id="email" class="input-child" type="text" name="email" placeholder=" Enter Email">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="password">password</label>
                    <input id="password" class="input-child" type="password" name="password" placeholder=" Enter Password">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="salaray">Salary</label>
                    <input id="salaray" class="input-child" type="text" name="salaray" placeholder=" Enter Salary">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="region">Region</label>
                    <input id="region" class="input-child" type="text" name="region" placeholder="Enter Region">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="role">Role</label>
                    <input id="role" class="input-child" type="text" name="role" placeholder="Enter Role">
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
