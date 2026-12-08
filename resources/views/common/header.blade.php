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
    @if (isset($pageLabel))
        <span class="crm-page-label">{{ $pageLabel }}</span>
        <div class="crm-header-identity">
            <span class="crm-header-avatar" aria-hidden="true">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
            <div><strong>{{ Auth::user()->name }}</strong><span>{{ ucfirst(Auth::user()->role) }}</span></div>
        </div>
    @elseif(Auth::user()->role == 'staff')
    <div class="header">
        <div style="margin-left: 20px; font-size:30px">
           Staff Panel
        </div>
    </div>
    @elseif(Auth::user()->role == 'admin')
    <div class="header">
        <div style="margin-left: 20px; font-size:30px">
           Admin Panel
        </div>
    </div>
    @endif
    @include('common.flash-messages')
</div>

