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
    @isset($pageLabel)
        <span class="crm-page-label">{{ $pageLabel }}</span>
    @else
    <div style="margin-left: 20px; font-size:30px">
        WELCOME TO MY CRM SYSTEM
    </div>
    @endisset
    @include('customer.flash-messages')

    <form class="profile" method="get"  action="/profile/{{session('customer')['id']}}" >
        <button class="profile-button" aria-label="My profile" @if (request()->is('profile/update', 'password/update', 'password')) aria-current="location" @elseif (request()->is('profile/*')) aria-current="page" @endif>
            @isset($pageLabel)
                <span class="crm-header-avatar" aria-hidden="true">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                <span>{{ Auth::user()->name }}</span>
            @else
                <img class="profile-logo" src="/images/profile-logo-1.png" alt="">
            @endisset
        </button>
    </form>

</div>
