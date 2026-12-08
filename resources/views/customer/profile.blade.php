<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/profile.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My profile · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace">
    
   @include('customer.header', ['pageLabel' => 'My profile'])

 <div class="content">
   @include('customer.sidebar', ['showWorkspaceBrand' => true])

    <div class="main-content">
        <div class="welcome"> YOUR PROFILE</div>

        <div class="product-info">
           <div class="label">ID : {{$profile->id}}</div>
           <div class="label">NAME : {{$profile->name}}</div>
           <div class="label">EMAIL : {{$profile->email}}</div>
           <div class="label">REGION : {{$profile->region}}</div>
           <div class="label">FAV ANIMAL : {{$profile->animal}}</div>
           <div class="label">FAV CAR : {{$profile->car}}</div>
           <div class="label">ACCOUNT CREATED ON : {{$profile->created_at->format('d-m-Y h:i A')}}</div>
           <form class="button" method="get" action="/profile/update">
            <button class="button-child" type="submit">Change credentials</button>
           </form>
        </div>

        

        
    </div>
 </div>


</body>
</html>