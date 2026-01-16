<div class="col-lg-3">
    <ul class="nav myaccount-tab-trigger" id="account-page-tab" role="tablist">
        <li class="nav-item">
            <a class="nav-link {{ (request()->segment(1) == 'profile')?'active':'' }} " id="account-dashboard-tab" href="{{ route('profile') }}" >{{ trans('home.profile') }}</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ (request()->segment(1) == 'edit_profile')?'active':'' }}" id="account-dashboard-tab" href="{{ route('edit_profile') }}" >{{ trans('home.edit_profile') }}</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ (request()->segment(1) == 'addresses')?'active':'' }} " id="account-dashboard-tab" href="{{ route('addresses.index') }}">{{ trans('home.addresses') }}</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ (request()->segment(1) == 'wallet')?'active':'' }} " id="account-dashboard-tab" href="{{ route('wallet') }}">{{ trans('home.wallet') }}</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ (request()->segment(1) == 'current_orders')?'active':'' }}" id="account-dashboard-tab" href="{{ route('current_orders') }}" >{{ trans('home.current_orders') }}</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ (request()->segment(1) == 'previous_orders')?'active':'' }} " id="account-dashboard-tab" href="{{ route('previous_orders') }}" >{{ trans('home.previous_orders') }}</a>
        </li>
                        
    </ul>
</div>