@extends('admin::layouts.admin')
<title>{{ __('admin.orders') }} / {{__('admin.add')}} {{__('admin.orders')}}</title>

@section('style')
<style>
    .cart-table tr td {
        font-size: large;
    }
    .select2-container {
        width: 100% !important;
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.orders') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.orders') }}">{{ __('admin.orders') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{__('admin.add')}} {{__('admin.orders')}}</li>
        </ol>
    </div>
    
</div>

<!-- Row -->
<form method="GET" action="{{ route('admin.orders.create') }}" id="change-branch-form">
    <div class="row">
        @if(! Auth::guard('admin')->user()->hasFinanceBox())
        <div class="col-md-12">
            <div class="alert alert-danger" id="alert_msg" role="alert">
                <i class="fa fa-exclamation-triangle" aria-hidden="true"></i> {{ trans('home.donot_have_financial_box') }}
            </div>
        </div>
        @endif
        <div class="form-group col-md-6">
            <label for="branch_id">{{ trans('admin.branches') }}</label>
            <select class="form-control select2" name="branch_id" id="branch_id" required>
                <option></option>
                @foreach($branches as $branch)
                <option value="{{ $branch->id }}" {{ (request()->has('branch_id') && $branch->id == request()->get('branch_id'))?'selected':'' }}>{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group col-md-6">
		    <label for="selected_meal_id">{{ trans('admin.search_for_meal') }}</label>
			<select class="form-control select2" id="selected_meal_id" name="selected_meal_id">
			    <option></option>
			    @foreach($meals as $menu_section_id => $section_meals)
			        @foreach($section_meals as $meal)
			        <option value="{{ $meal->id }}">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</option>
			        @endforeach
			    @endforeach
			</select>
		</div>
    </div>
</form>

@if($current_branch != null && $current_branch != '')
<div class="row">
    @if($menu_sections != null && count($menu_sections) > 0)
    <div class="col-md-12 col-lg-12 mb-3">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            @foreach($menu_sections as $key => $menu_section)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ ($key == 0)?'active':'' }}" id="section-tab-{{ $menu_section->id }}" data-toggle="tab" data-target="#section-{{ $menu_section->id }}" type="button" role="tab" aria-controls="section-{{ $menu_section->id }}" aria-selected="true">
                    {{ (App::getLocale() == 'en')?$menu_section->title_en:$menu_section->title_ar }}
                </button>
            </li>
            @endforeach
        </ul>
    </div>
	<div class="col-md-8 col-lg-8">
	    <div class="tab-content" id="myTabContent">
	        @foreach($menu_sections as $key => $menu_section)
	        <div class="tab-pane fade {{ ($key == 0)?'show active':'' }}" id="section-{{ $menu_section->id }}" role="tabpanel" aria-labelledby="section-tab-{{ $menu_section->id }}">
	            
	        </div>
	        @endforeach
	    </div>
	</div>
	<div class="col-md-4 col-lg-4">
		
		<form action="{{ route('admin.orders.store') }}" method="POST" id="new-order-form">
	        @csrf
	        
            <div class="card custom-card">
            	<div class="card-body h-100">
            		<div class="row">
            		    <div class="col-sm-12">
            				<div class="form-group">
            				    <h5>{{ trans('admin.order_type') }}</h5>
            			        <label for="delivery_order">
            			            <input type="radio" name="order_type" {{ ($cart != null && $cart->order_type == 'delivery')?'checked':'' }} id="delivery_order" value="delivery" />
            			            {{ trans('admin.delivery') }}
            			        </label>
            			        
            			        <label for="pickup_order">
            			            <input type="radio" name="order_type" {{ ($cart != null && $cart->order_type == 'pickup')?'checked':'' }} id="pickup_order" value="pickup" />
            			            {{ trans('admin.pickup') }}
            			        </label>
            			        
            			        <label for="dine_in_order">
            			            <input type="radio" name="order_type" {{ ($cart != null && $cart->order_type == 'dine_in')?'checked':'' }} {{ (! $cart)?'checked':'' }} id="dine_in_order" value="dine_in" />
            			            {{ trans('admin.dine_in') }}
            			        </label>
            			    </div>
            		    </div>
            		</div>
            	</div>
            </div>
            
            @if($tables != null && count($tables) > 0)
            <div class="card custom-card" id="tables-div" style="display:{{ ((($cart != null && $cart->order_type == 'dine_in') || ! $cart))?'block':'none' }}">
            	<div class="card-body h-100">
            		<div class="row">
            		    <div class="col-sm-12">
            				<div class="form-group">
            				    <label for="table_id">{{ trans('admin.tables') }}</label>
            				    <select id="table_id" name="table_id" class="form-control select2">
            				        <option></option>
            				        @foreach($tables as $table)
            				        <option value="{{ $table->id }}" {{ ($cart != null && $cart->table_id == $table->id)?'selected':'' }}>{{ $table->name }} / {{ $table->hall }}</option>
            				        @endforeach
            				    </select>
            				</div>
            			</div>
            		</div>
            	</div>
            </div>
            @endif
            <div class="card custom-card" id="delivery-data" style="display: {{ ($cart != null && $cart->order_type == 'delivery')?'block':'none' }};">
            	<div class="card-body h-100">
            		<div class="row">
            		    <div class="col-md-12">
                            <div class="alert alert-danger" id="alert_order_msg" style="display:none;" role="alert">
                                <i class="fa fa-exclamation-triangle" aria-hidden="true"></i> <p class="message"></p>
                            </div>
                        </div>
            		    <div class="col-sm-8">
            				<div class="form-group">
            				    <label for="phone_number">{{ trans('admin.search_user_phone') }}</label>
            				    <input type="text" pattern="[0-9]*" class="form-control" name="phone_number" id="phone_number" placeholder="{{ trans('admin.phone') }}" />
            			    </div>
            			</div>
            			
            			<div class="col-sm-4">
            			    <button class="btn btn-success mt-3" id="search-user-phone" type="button">{{ trans('admin.search') }}</button>
            			</div>
            			
            		</div>
            		
            		<div class="row" id="user-addresses">
            		    
            		</div>
            	</div>
            </div>
    
    		<div id="cart-content">
    			
    		</div>
    	</form>
	</div>
	
	<!-- meal details Modal -->
    <div class="modal fade" id="meal_modal" tabindex="-1" aria-labelledby="meal_modal_label" aria-hidden="true">
        <div class="modal-dialog" style="max-width:50%">
            <div class="modal-content">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="meal_modal_label">{{ trans('home.meal_details') }}</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
                </div>
                
                <div class="modal-body" id="meal_details">
                    
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('home.cancel') }}</button>
                    <button type="button" class="btn btn-primary" id="add_to_cart_btn">{{ trans('home.add_to_cart') }}</button>
                </div>
                
            </div>
        </div>
    </div>
    
    <!-- meal details Modal -->
    <div class="modal fade" id="order_invoice_modal" tabindex="-1" aria-labelledby="order_invoice_modal_label" aria-hidden="true">
        <div class="modal-dialog" style="max-width:50%">
            <div class="modal-content">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="order_invoice_modal_label">{{ trans('home.order_invoice') }}</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
                </div>
                
                <div class="modal-body" id="order_invoice">
                    
                </div>
                
                <div class="modal-footer">
                    {{--<button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('home.cancel') }}</button>--}}
                    <button type="button" class="btn btn-primary" id="print_invoice_btn">{{ trans('home.print_invoice') }}</button>
                    <a href="{{ route('admin.orders.create',['branch_id' => $current_branch->id]) }}" class="btn btn-primary">{{ trans('home.add_new_order') }}</a>
                </div>
                
            </div>
        </div>
    </div>
	@endif
</div>
<!-- End Row -->
@endif

@endsection

@section('script')
<script>
    $('#branch_id').on('change',function(){
        $('#change-branch-form').submit();
    });
    
    @if($current_branch != null && $current_branch != '')
    
    $('#add_to_cart_btn').on('click',function(){
        
        var form = $('#add_to_cart_from');
        var url = form.attr('action'); // Get the action URL from the form
        var form_data = form.serialize();
        var order_type = $('input[name="order_type"]:checked').val();
        form_data += ('&order_type='+order_type);
        if(order_type == 'delivery'){
            var user_address = $('input[name="user_address_id"]:checked').val();
            if(user_address !== undefined && user_address != null && user_address != ''){
                form_data += ('&user_address='+user_address);
            }
            
            var area_id = $('#area_id').val();
            if(area_id !== undefined && area_id != null && area_id != ''){
                form_data += ('&area_id='+area_id);
            }
        }else if(order_type == 'dine_in'){
            var table_id = $('#table_id').val();
            form_data += ('&table_id='+table_id);
        }
        //console.log(form_data,order_type);
        
        $.ajax({
            type: "POST",
            url: url,
            data: form_data, // Serialize form data into a URL-encoded string
            success: function(data) {
                buildCart();
                $('#success_msg').attr('style','display:block');
                setTimeout(function(){
                    $('#meal_modal').modal('hide');
                },1000);
            },
            error: function(jqXHR, textStatus, errorMessage) {
                var response = JSON.parse(jqXHR.responseText);
                if(response !== undefined && response.error_msg != undefined){
                    $('#alert_msg .message').html(response.error_msg);
                    $('#alert_msg').attr('style','display:block');
                }
                //console.log(response);
            }
        });
    });
    
    $('#selected_meal_id').on('change',function(){
        var meal_id = $(this).val();
        var branch_id = $('#branch_id').val();
        if(branch_id != null && branch_id != ''){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                }
            });
            $.ajax({
                url:"{{ route('admin.orders.mealDetails') }}",
                type:'post',
                data:{meal_id:meal_id,branch_id:branch_id},
                success:function(data)
                {
                    $('#meal_details').html(data.html);
                    $('#meal_modal').modal('show');
                }
            });
        }else{
            $('#branch_id').select2('focus');
            $('#branch_id').select2('open');
        }
    });
    
    $('#search-user-phone').on('click',function(){
        var phone_number = $('#phone_number').val();
        var branch_id = $('#branch_id').val();
        
        if(phone_number != null && phone_number != ''){
            
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                }
            });
            $.ajax({
                url:"{{ route('admin.orders.searchUsers') }}",
                type:'post',
                data:{phone_number:phone_number,branch_id:branch_id},
                success:function(data)
                {
                    $('#user-addresses').html(data.html);
                    $('#area_id').select2({
                        'placeholder':'{{ trans('admin.areas') }}',
                    });
                    
                    $('input[name="user_address_id"]').on('change',function(){
                        buildCart();
                    });
                    
                    $('#area_id').on('change',function(){
                        buildCart();
                    });
                    
                    $('#use_wallet_discount').on('change',function(){
                        if(confirm('{{ trans('home.are_you_sure?') }}')){
                            var user_id = $('#user_id').val();
                            
                            var wallet_discount_status = false;
                            if($(this).is(':checked')){
                                wallet_discount_status = true;
                            }
                            
                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                }
                            });
                            $.ajax({
                                url:"{{ route('admin.orders.walletDiscount') }}",
                                type:'post',
                                data:{user_id:user_id,wallet_discount_status:wallet_discount_status},
                                success:function(data)
                                {
                                    buildCart();
                                }
                            });
                        }
                    });
                }
            });
        }else{
            alert('Please insert phone number');
        }
    });
    
    $('input[name="order_type"]').on('change',function(){
        var order_type = $(this).val();
        
        if(order_type == 'delivery'){
            $('#delivery-data').attr('style','display:block;');
            $('#tables-div').attr('style','display:none;');
        }else if(order_type == 'dine_in'){
            $('#delivery-data').attr('style','display:none;');
            $('#tables-div').attr('style','display:block;');
        }
        else{
            $('#delivery-data').attr('style','display:none;');
            $('#tables-div').attr('style','display:none;');
        }
        buildCart();
    });
    
    $('#table_id').on('change',function(){
        buildCart();
    });
    function buildCart(){
        var branch_id = $('#branch_id').val();
        var order_type = $('input[name="order_type"]:checked').val();
        //console.log(order_type);
        var user_address = '';
        var area_id = '';
        var table_id = '';
        
        if(order_type == 'delivery'){
            user_address = $('input[name="user_address_id"]:checked').val();
            area_id = $('#area_id').val();
        }else if(order_type == 'dine_in'){
            table_id = $('#table_id').val();
        }
        
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            }
        });
        $.ajax({
            url:"{{ route('admin.orders.getCart') }}",
            type:'post',
            data:{branch_id:branch_id,order_type:order_type,user_address:user_address,area_id:area_id,table_id:table_id},
            success:function(data)
            {
                $('#cart-content').html(data.html);
                
                $('.delete-item').on('click', function() {
                    var item_id = $(this).data('itemid');
                    var cart_id = $(this).data('cartid');
            
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        }
                    });
                    $.ajax({
                        url: "{{ route('admin.orders.deleteCartItem') }}",
                        type: 'POST',
                        data: {
                            item_id: item_id,
                            cart_id: cart_id
                        },
                        success: function(data) {
                            buildCart();
                        }
                    });
                });
                $('#save_finish_later').on('click',function(){
                    var cart_id = $(this).attr('data-cartid');
                    
                    if(cart_id != null && cart_id != ''){
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                            }
                        });
                        $.ajax({
                            url:"{{ route('admin.orders.saveCart') }}",
                            type:'post',
                            data:{cart_id:cart_id},
                            success:function(data)
                            {
                                location.reload();
                            }
                        });
                    }
                });
                
                $('#new-order-btn').on('click',function(){
                    var form = $('#new-order-form');
                    var url = form.attr('action'); // Get the action URL from the form
                    var form_data = form.serialize();
                    
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: form_data, // Serialize form data into a URL-encoded string
                        success: function(data) {
                            //location.reload();
                            if(data.order_id !== undefined){
                                $.ajaxSetup({
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                    }
                                });
                                $.ajax({
                                    url:"{{ url('admin/orders/print_invoice') }}/"+data.order_id,
                                    type:'post',
                                    data:{},
                                    success:function(data)
                                    {
                                        if(data.html !== undefined){
                                            $('#order_invoice').html(data.html);
                                            $('#order_invoice_modal').modal('show');
                                            
                                            $('#print_invoice_btn').on('click',function(){
                                                var divToPrint=document.getElementById('order_invoice');
                                        
                                                var newWin=window.open('','Print-Window');
                                                
                                                newWin.document.open();
                                                
                                                newWin.document.write('<html><body onload="window.print()" style="direction: rtl;">'+divToPrint.innerHTML+'</body></html>');
                                                
                                                newWin.document.close();
                                            });
                                        }
                                    },
                                    error: function(jqXHR, textStatus, errorMessage) {
                                        
                                    }
                                });
                                
                            }
                        },
                        error: function(jqXHR, textStatus, errorMessage) {
                            var response = JSON.parse(jqXHR.responseText);
                            if(response !== undefined && response.error_msg != undefined){
                                $('#alert_order_msg .message').html(response.error_msg);
                                $('#alert_order_msg').attr('style','display:block');
                            }
                            //console.log(response);
                        }
                    });
                });
            }
        });
    };
    var meals = <?php echo json_encode($meals) ?>;
    
    function buildMenu(){
        $.each(meals,function(menu_section_id,menu_section_meals){
            var section_div = $(('#section-'+menu_section_id));
            var html = '<div class="row">';
            $.each(menu_section_meals,function(index,meal){
                html += '<div class="col-sm-6 col-lg-4 pr-1 pl-1">';
    			html += 	'<div class="card item-card custom-card">';
    			html += 		'<div class="card-body h-100">';
    			html += 			'<div class="product h-100">';
    			html += 				'<div class="text-center product-img">';
    			html += 					'<img src="{{ url('uploads/meals/source') }}/'+meal.image+'" alt="'+meal.title_ar+'" class="img-fluid">';
    			html += 				'</div>';
    			html += 				'<div class="text-center mt-4">';
    			@if(App::getLocale() == 'en')
    			html += 					'<h5 class="mb-0 mt-2">'+meal.title_en+'</h5>';
    			@else
    			html += 					'<h5 class="mb-0 mt-2">'+meal.title_ar+'</h5>';
    			@endif
    			html += 					'<div class="price mt-2 h5 mb-0">';
    			if(meal.mealPrice.discount_price > 0){
    			    html += 					'<s class="h5 text-muted mr-4">'+meal.mealPrice.meal_price+' {{ trans('home.EGP') }}</s> '+meal.mealPrice.meal_discount_price+' {{ trans('home.EGP') }}';
    			}else{
    			    html += 					meal.mealPrice.meal_price+' {{ trans('home.EGP') }}';
    			}
    			html += 					'</div>';
    			html += 					'<hr/>';
    			html += 					'<button type="button" class="btn btn-primary mt-1 add_to_cart" data-mealid="'+meal.id+'">{{ __('admin.add') }}</button>';
    			html += 				'</div>';
    			html += 			'</div>';
    			html += 		'</div>';
    			html += 	'</div>';
    			html += '</div>';
            });
            html += '</div>';
            section_div.html(html);
            
            $('.add_to_cart').on('click',function(){
                var meal_id = $(this).data('mealid');
                var branch_id = $('#branch_id').val();
                if(branch_id != null && branch_id != ''){
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        }
                    });
                    $.ajax({
                        url:"{{ route('admin.orders.mealDetails') }}",
                        type:'post',
                        data:{meal_id:meal_id,branch_id:branch_id},
                        success:function(data)
                        {
                            $('#meal_details').html(data.html);
                            $('#meal_modal').modal('show');
                        }
                    });
                }else{
                    $('#branch_id').select2('focus');
                    $('#branch_id').select2('open');
                }
            });
        });
    }
    
    buildMenu();
    buildCart();
    @endif
</script>
@endsection