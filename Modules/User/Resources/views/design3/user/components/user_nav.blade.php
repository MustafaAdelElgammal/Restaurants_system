 <div class="col-lg-3 col-md-12 profile-side">
        <div class="avatar-upload">
            <!--<div class="avatar-edit">-->
            <!--    <input type='file' id="imageUpload" accept=".png, .jpg, .jpeg" />-->
            <!--    <label for="imageUpload"><i class="fas fa-pen"></i></label>-->
            <!--</div>-->
            <div class="avatar-preview">
                @if($user->image != null && $user->image != '')
                    <img src="{{ url('uploads/users/source') }}/{{ $user->image }}" />
                    <div id="imagePreview" style="background-image: {{ url('uploads/users/source') }}/{{ $user->image }}"></div>
                @else
                    <img src="{{ asset('Design3/img/user-icon.png') }}" />
                @endif
            </div>
        </div>
        <h3 class="name">{{ $user->name }}</h3>
        <ul>
            
            <li><a class="{{ (request()->segment(1) == 'profile')?'active':'' }}" href="{{ route('profile') }}"><i class="fas fa-user"></i> {{ trans('home.profile') }}</a></li>
            <li><a class="{{ (request()->segment(1) == 'edit_profile')?'active':'' }}" href="{{ route('edit_profile') }}"><i class="fas fa-pen"></i>{{ trans('home.edit_profile') }}</a></li>
            <li><a class="{{ (request()->segment(1) == 'addresses')?'active':'' }}" href="{{ route('addresses.index') }}"><i class="fas fa-map-marker-alt"></i>{{ trans('home.addresses') }}</a></li>
            <li><a class="{{ (request()->segment(1) == 'wallet')?'active':'' }}" href="{{ route('wallet') }}"><i class="fa-shopping-basket"></i> {{ trans('home.wallet') }}</a></li>
            <li><a class="{{ (request()->segment(1) == 'current_orders')?'active':'' }}" href="{{ route('current_orders') }}"><i class="fa-shopping-basket"></i> {{ trans('home.current_orders') }}</a></li>
            <li><a class="{{ (request()->segment(1) == 'previous_orders')?'active':'' }}" href="{{ route('previous_orders') }}"><i class="fas fa-trophy"></i> {{ trans('home.previous_orders') }}</a></li>

        </ul>
    </div>