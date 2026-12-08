<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="crm-theme crm-sign-in">
    <header class="crm-sign-in-header">
        <span>CRM System</span>
        <a class="crm-sign-up-link" href="/signup">Sign up</a>
    </header>

    <main class="crm-sign-in-main">
        <h1>Login</h1>

        <form class="form" method="post" action="/login">
            @csrf
            <label for="login-email">Email</label>
            <input id="login-email" class="input-child" type="text" name="email" autocomplete="username">

            <label for="login-password">Password</label>
            <input id="login-password" class="input-child" type="password" name="password" autocomplete="current-password">

            @if ($errors->any())
                <ul class="crm-sign-in-errors" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <button class="button-child" type="submit">Login</button>
        </form>

        <nav class="crm-sign-in-links" aria-label="Account actions">
            <a href="/password/forget">Forgot password?</a>
        </nav>
    </main>
</body>
</html>
