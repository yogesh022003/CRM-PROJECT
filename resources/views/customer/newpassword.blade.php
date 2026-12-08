<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/update.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New password · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace crm-theme-form crm-theme-registration">

    @include('customer.header', ['pageLabel' => 'New password'])

 <div class="content">
    @include('customer.sidebar', ['showWorkspaceBrand' => true])
    <div class="main-content">
        <div class="welcome">NEW PASSWORD</div>

        <div class="product-info">
           <form class="form" method="post" action="/password/new">
                @csrf
                <div class="crm-registration-field">
                    <label class="label-child" for="password">New Password</label>
                    <input id="password" class="input-child" type="password" name="password" placeholder="..Enter new password">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="password_confirmation">Confirm Password</label>
                    <input id="password_confirmation" class="input-child" type="password" name="password_confirmation" placeholder="..Confirm new password">
                </div>
                <div id="msg">
                    @if($errors->any())
                    @foreach ($errors->all() as $error )
                        {{ $error }}     
                    @endforeach
                    @endif
                </div>
                <div class="button">
                    <button class="button-child" type="submit">Submit</button>
                </div>
            </form>

        </div>

    </div>
 </div>
</body>
</html>