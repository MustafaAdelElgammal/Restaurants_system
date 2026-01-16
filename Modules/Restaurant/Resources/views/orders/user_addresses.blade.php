
@if($user != null && $user != '')
    <div class="col-sm-12">
    	<div class="form-group">
    	    <h5>
    	        {{ trans('admin.find_user_with_name') }} : <br/>
    	        {{ $user->name }}
    	        <input type="hidden" value="{{ $user->id }}" name="user_id" id="user_id" />
    	    </h5>
        </div>
    </div>
    @if($user_addresses != null && count($user_addresses) > 0)
    <div class="col-sm-12">
        <h5>{{ trans('admin.user_addresses') }}</h5>
    	@foreach($user_addresses as $user_address)
    	<div class="form-group">
    	    <label for="user_address_id{{ $user_address->id }}">
    	        <input type="radio" value="{{ $user_address->id }}" name="user_address_id" id="user_address_id{{ $user_address->id }}" />
    	        {{ $user_address->getArea->name_ar ?? '' }}
    	        @if($user_address->street != null && $user_address->street != '')
    	         - {{ $user_address->street }}
    	        @endif
    	        
    	        @if($user_address->special_sign != null && $user_address->special_sign != '')
    	         - {{ $user_address->special_sign }}
    	        @endif
    	        
    	        @if($user_address->extra_info != null && $user_address->extra_info != '')
    	         - {{ $user_address->extra_info }}
    	        @endif
    	        
    	        @if($user_address->building_number != null && $user_address->building_number != '')
    	         - {{ $user_address->building_number }}
    	        @endif
    	        
    	        @if($user_address->floor_number != null && $user_address->floor_number != '')
    	         - {{ $user_address->floor_number }}
    	        @endif
    	        
    	        @if($user_address->apartment_number != null && $user_address->apartment_number != '')
    	         - {{ $user_address->apartment_number }}
    	        @endif
    	    </label>
        </div>
        @endforeach
    </div>
    @endif
@else
    <div class="col-sm-12">
    	<div class="form-group">
    	    <h5>
    	        {{ trans('admin.phone_not_fount_add_user_name') }} : <br/>
    	    </h5>
        </div>
    </div>
    
    <div class="col-sm-12">
    	<div class="form-group">
    	    <label for="user_name">{{ trans('admin.name') }}</label>
    	    <input type="text" name="user_name" id="user_name" placeholder="{{ trans('admin.name') }}" class="form-control" />
    	</div>
    </div>
@endif

<div class="col-sm-12">
    <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseAddAddress" aria-expanded="false" aria-controls="collapseAddAddress">{{ trans('admin.add_new_address') }}</button>

    <div class="collapse" id="collapseAddAddress">
        <div class="row mt-3">
            <div class="col-sm-12">
            	<div class="form-group">
            	    <label for="area_id">{{ trans('admin.areas') }} <span style="color:red;font-size: 20px;">*</span></label>
            	    <select class="form-control" id="area_id" name="area_id">
            	        <option></option>
            	        @foreach($areas as $area)
            	        <option value="{{ $area->id }}">{{ $area->name_ar }}</option>
            	        @endforeach
            	    </select>
            	</div>
            </div>
            <div class="col-sm-12">
            	<div class="form-group">
                    <label for="street">{{ __('home.street') }} <span style="color:red;font-size: 20px;">*</span></label>
                    <input type="text" name="street" id="street" class="form-control" placeholder="{{ __('home.street') }}" />
                </div>
            </div>
            <div class="col-sm-6">
            	<div class="form-group">
                    <label for="phone">{{ __('home.phone') }} 2 </label>
                    <input type="text" name="phone" id="phone" class="form-control" placeholder="{{ __('home.phone') }} 2" />
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="building_number">{{ __('home.building_number') }}</label>
                    <input type="text" name="building_number" id="building_number" class="form-control" placeholder="{{ __('home.building_number') }}" />
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="floor_number">{{ __('home.floor_number') }}</label>
                    <input type="text" name="floor_number" id="floor_number" class="form-control" placeholder="{{ __('home.floor_number') }}" />
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="apartment_number">{{ __('home.apartment_number') }}</label>
                    <input type="text" name="apartment_number" id="apartment_number" class="form-control" placeholder="{{ __('home.apartment_number') }}" />
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="special_sign">{{ __('home.special_sign') }}</label>
                    <textarea class="form-control" rows="3" name="special_sign" id="special_sign"></textarea>
                </div>
            </div>
        </div>
    </div>
</div>

@if($user != null && $user != '')
    
    @if($user->total_balance > 0)
    <div class="col-sm-12 mt-3" style="padding-right: 5px;padding-left: 5px;">
        <div class="card custom-card">
            <div class="card-body h-100">
                <div class="form-group">
                    <input type="checkbox" name="wallet_discount" value="{{ $user->total_balance }}" id="use_wallet_discount">
                    <label for="use_wallet_discount">
                        {{ trans('home.use_your_points') }} ({{ (int)$user->total_points }} {{ trans('home.point') }}) {{ trans('home.get_discount') }} ({{ number_format($user->total_balance,2) }} {{ __('home.EGP') }})
                    </label>
                </div>
            </div>
        </div>
    </div>
    @endif

@endif