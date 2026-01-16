<div class="card">
    <h3>{{ __('home.my_profile') }}</h3>
        <ul class="px-0">
            <li><a  class=" hvr-forward {{ (request()->segment(1) == 'profile')?'active':'' }}" href="{{ route('profile') }}"><i class="fas fa-user"></i> {{ trans('home.profile') }}</a></li>
            <li><a class=" hvr-forward {{ (request()->segment(1) == 'edit_profile')?'active':'' }}" href="{{ route('edit_profile') }}"><i class="fas fa-user-edit"></i>{{ trans('home.edit_profile') }}</a></li>
            <li><a class=" hvr-forward {{ (request()->segment(1) == 'addresses')?'active':'' }}" href="{{ route('addresses.index') }}"><i class="fas fa-map-marker-alt"></i>{{ trans('home.addresses') }}</a></li>
            <li><a class=" hvr-forward {{ (request()->segment(1) == 'wallet')?'active':'' }}" href="{{ route('wallet') }}"><i class="fas fa-map-marker-alt"></i>{{ trans('home.wallet') }}</a></li>  
        </ul>
        <hr>
    <h3>{{ trans('home.orders') }}</h3>
        <ul class="px-0">
            <li><a class="hvr-forward {{ (request()->segment(1) == 'current_orders')?'active':'' }}" href="{{ route('current_orders') }}"><i class="fas fa-spinner fa-spin"></i> {{ trans('home.current_orders') }}</a></li>
            <li><a class="hvr-forward {{ (request()->segment(1) == 'previous_orders')?'active':'' }}" href="{{ route('previous_orders') }}"><i class="fas fa-check-double"></i> {{ trans('home.previous_orders') }}</a></li>
        </ul>
</div>