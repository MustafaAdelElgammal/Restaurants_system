@extends('admin::layouts.admin')
@section('style')

<!---DataTables css-->
<link href="{{asset('public/backend/assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{asset('public/backend/assets/plugins/datatable/responsivebootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{asset('public/backend/assets/plugins/datatable/fileexport/buttons.bootstrap4.min.css')}}" rel="stylesheet" />
<style>
 
    .select2{
        width:100%!important;
    }
   
    
        .table th, .table td {
            padding: 0px 0px;
            line-height: 1.462;
        }
</style>
@endsection
@section('content')
<!-- Page Header -->
<!--<div class="page-header">-->
<!--	<div>-->
		<!--<h2 class="main-content-title tx-24 mg-b-5">Welcome To Dashboard</h2>-->
		<!--<ol class="breadcrumb">-->
		<!--	<li class="breadcrumb-item"><a href="{{route('admin.home')}}">{{__('admin.home')}}</a></li>-->
		<!--	<li class="breadcrumb-item active" aria-current="page">{{__('admin.'.request()->segment(2))}}</li>-->
		<!--</ol>-->
<!--	</div>-->
	
<!--</div>-->
<!-- End Page Header -->
<!-- Row -->
 <form action="{{ route('admin.receive_items.store') }}" method="post" class="needs-validation" enctype="multipart/form-data">
        @csrf
<div class="row">
    <div class="col-lg-12 col-md-12">
        <div class="card custom-card">
            <div class="card-body">
                <div>
                    <h6 class="card-name mb-1">{{__('admin.ReceiveItem')}}</h6>
                </div>
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card custom-card">
                        <div class="card-body">
                                <div class="row top-select">
                                     <div class="col-3">
                                         <div class="form-group">
                                        <!--<label for="company_id">{{__('admin.Company')}}: </label>-->
                                        <p class="mg-b-10">{{__('admin.Company')}}: </p>
                                        <select name="company_id_head"  class="form-control company_id select2">
                                           
                                            @foreach($companies as $key => $company)

                                            <option value="{{$company->id}}" {{ old('company_id') == $company->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $company->name_ar :  $company->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('company_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    </div>
                                     <div class="col-3">
                                    <div class="form-group">
                                        <!--<label for="branch_id">{{__('admin.branch')}}: </label>-->
                                        <p class="mg-b-10">{{__('admin.branch')}}: </p>
                                        <select name="branch_id_head"  class="form-control select2 branch_id">
                                          
                                            @foreach($branches as $key => $branch)

                                            <option value="{{$branch->id}}" {{ old('branch_id') == $branch->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $branch->name_ar :  $branch->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('branch_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    </div>
                                      <div class="col-3">
                                            <div class="form-group">
                                                <label for="date">{{__('admin.date')}}: </label>
                                                <input type="text" name="date_head" id="date_head" value="{{ old('date',date('Y-m-d')) }}" class="form-control fc-datepicker" required>
                                                @error('date')<span class="text-danger">{{ $message }}</span>@enderror
                                            </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label for="invoice_number">{{__('admin.invoice_number')}}: </label>
                                            <input type="text" name="invoice_number" id="invoice_number" readonly value="" class="form-control" >
                                            @error('invoice_number')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-3">
                                        <div class="form-group">
                                        <label for="type_head">{{__('admin.type')}}: </label><span class="text-danger">*</span>
                                        <!--<p class="mg-b-10">{{__('admin.type')}}: </p>-->
                                        <select name="type_head" id="type" class="form-control select2" required>
                                            <option></option>
                                            <option value="receive_item" {{ old('type_head') == 'receive_item' ? 'selected' : '' }}>{{__('admin.receive_item')}}</option>
                                            <option value="return_item" {{ old('type_head') == 'return_item' ? 'selected' : '' }}>{{__('admin.return_item')}}</option>
                                            <option value="purchase_order" {{ old('type_head') == 'purchase_order' ? 'selected' : '' }}>{{__('admin.purchase_order')}}</option>
                                        </select>
                                    </div>   
                                    </div>   
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label for="to_type" class="to_type_label">{{__('admin.towho')}}: </label><span class="text-danger">*</span>
                                            <!--<p class="mg-b-10">{{__('admin.towho')}}: </p>-->
                                            <select name="to_type" id="towho" class="form-control select2" required>
                                                <option></option>
                                                <option value="vendor" {{ old('to_type') == 'vendor' ? 'selected' : '' }}>{{__('admin.vendor')}}</option>
                                                <option value="client" {{ old('to_type') == 'client' ? 'selected' : '' }}>{{__('admin.client')}}</option>
                                                <option value="store" {{ old('to_type') == 'store' ? 'selected' : '' }}>{{__('admin.store')}}</option>
                                                <option value="employee" {{ old('to_type') == 'employee' ? 'selected' : '' }}>{{__('admin.employee')}}</option>
                                            </select>
                                            @error('to_type')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="form-group d-none" id="receipt_assets">
                                            <label for="receipt_assets">{{ __('admin.receipt_assets') }}:
                                            </label>
                                            <input type="checkbox" name="receipt_assets"
                                                value="{{ old('receipt_assets',1) }}" class="ckbox">
                                            @error('receipt_assets')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div> 
                                      
                                      <div class="col-3">
                                          <div class="form-group">
                                            <label for="vendor_or_store_id" id="labeltextvendor">{{__('admin.to vendor')}}: </label><span class="text-danger">*</span>
                                            <!--<p class="mg-b-10">{{__('admin.vendor')}}: </p>-->
                                            <select name="vendor_or_store_id" id="vendor_or_store_id"  class="form-control select2" required>
                                                <option></option>
                                                @foreach($vendors as $key => $vendor)
    
                                                <option value="{{$vendor->id.',Modules\\ReceivableAndPayable\\Entities\\Client'}}" {{ old('vendor_or_store_id') == $vendor->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? ($vendor->code .' - '.$vendor->name_ar) :  ($vendor->code .' - '. $vendor->name_en)}}</option>
                                                @endforeach
                        
                                            </select>
                                            @error('vendor_or_store_id')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                         
                                         
                                    </div>
                                    <div class="col-3">
                                         
                                   <div class="form-group">
                                            <label for="store_id" id="labeltextstore">{{__('admin.from store')}}: </label><span class="text-danger">*</span>
                                            <!--<p class="mg-b-10">{{__('admin.store')}}: </p>-->
                                            <select name="store_id" id="store_id"  class="form-control select2" required>
                                                @foreach($stores as $key => $store)
                                                <option value="{{$store->id}}" {{ old('store_id') == $store->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? ($store->code .' - '.$store->name_ar) :  ($store->code .' - '.$store->name_en)}}</option>
                                                @endforeach
    
                                            </select>
                                            @error('store_id')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                          
                                    <!--     <div class="form-group">-->
                                    <!--    <label for="status">{{__('admin.Status')}}: </label>-->
                                        <!--<p class="mg-b-10">{{__('admin.Status')}}: </p>-->
                                    <!--    <select name="status_head" class="form-control select2">-->
                                    <!--        <option value="1" {{ old('status')  }} selected>{{__('admin.Active')}}</option>-->
                                    <!--        <option value="0" {{ old('status')  }}>{{__('admin.Inactive')}}</option>-->
                                    <!--    </select>-->
                                    <!--    @error('status')<span class="text-danger">{{ $message }}</span>@enderror-->
                                    <!--</div>-->
                                            
                                    </div>    
                                
                                   
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="note_head">{{__('admin.note_head')}}: </label>
                                            <textarea name="note_head" value="{{ old('note_head') }}" class="form-control"></textarea>
                                            @error('note_head')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                  
                                </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12 ">
                        <div class="card custom-card">
                        <div class="card-body">
                            <div>
                                <h6 class="card-name mb-1">{{__('admin.ReceiveItemDetails')}}</h6>
                            </div>
                            <!-- Row -->
        					<div class="table-responsive">
        					    <!--<table id="example-input" class="table table-bordered text-nowrap">-->
        					    <table class="table table-bordered">
									<thead>
										<tr>
											<th>{{__('admin.action')}}</th>
											<th>{{__('admin.Serial')}}: </th>
											<th>{{__('admin.product')}}: </th>
											<th>{{__('admin.unit')}}: </th>
											<th>{{__('admin.quantity')}}:</th>
											<th>{{__('admin.price')}}:</th>
											<th>{{__('admin.note')}}: </th>
										</tr>
									</thead>
									<tbody id="trans-details-row">
										<tr class="end-trans-div">
										      <!-- Add Row Button -->
                                            <td><button type="button" class="btn btn-danger  btn-sm delete-trans-details-div"><i class="fa fa-trash"></i></button></td>
                                          
                                            <!-- Serial Number -->
                                            <td>
                                                <input 
                                                    class="form-control serial " 
                                                    type="text" 
                                                    readonly 
                                                    name="serial[]" 
                                                    value="{{ old('serial', 1) }}" 
                                                    required
                                                >
                                            </td>
                                        
                                            <!-- Product Selector -->
                                            <td>
                                                <div class="d-flex align-items-center" style="position: relative;">
                                                    <select 
                                                        class="form-control custom-select product_id select-sm select2 flex-grow-1" 
                                                        name="product_id[]" 
                                                        required
                                                    >
                                                        <option></option>
                                                        @foreach($products as $product)
                                                            <option 
                                                                value="{{ $product->id . ',' . $product->code }}" 
                                                                data-product-unit="{{ $product->unit_id }}"
                                                                data-product-price="{{ $product->price }}"
                                                                data-retail-price="{{ $product->retail_price }}"
                                                                data-product-type="{{ $product->type }}"
                                                                {{ old('product_id') == $product->id ? 'selected' : null }}
                                                            >
                                                                {{ $product->code . ' - ' . $product->name_ar }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button 
                                                        type="button" 
                                                        class="btn btn-info btn-sm ml-2 product_filter"
                                                    >
                                                        <i class="fas fa-filter"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        
                                            <!-- Unit Selector -->
                                            <td>
                                                <div style="position: relative;">
                                                <select 
                                                    class="form-control custom-select unit_id select-sm select2" 
                                                    name="unit_id[]" 
                                                    required
                                                >
                                                    <option></option>
                                                    @foreach($units as $unit)
                                                        <option 
                                                            value="{{ $unit->id }}" 
                                                            {{ old('unit_id') == $unit->id ? 'selected' : null }}
                                                        >
                                                            {{ $unit->name_ar }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                </div>  
                                            </td>
                                        
                                            <!-- Quantity -->
                                            <td>
                                                <input 
                                                    type="number" 
                                                    step="1"
                                                    min="1"
                                                    class="form-control text-right quantity " 
                                                    name="quantity[]" 
                                                    value="{{ old('quantity',1) }}" 
                                                    required
                                                >
                                            </td>
                                                <td>
                                                    <input 
                                                        type="number"
                                                        class="form-control" 
                                                        name="price[]" 
                                                        step="0.01"
                                                        rows="1" 
                                                        value="0"
                                                    >
                                                </td>
                                            <!-- Notes -->
                                            <td>
                                                <textarea 
                                                    class="form-control note" 
                                                    name="note[]" 
                                                    rows="1"
                                                ></textarea>
                                            </td>
                                        
                                          
                                        </tr>

										
									</tbody>
									<tfoot>
									    <tr>
									          <td>
                                                <button 
                                                    type="button" 
                                                    class="btn btn-info btn-sm" 
                                                    id="add-trans-details-div"
                                                >
                                                    <i class="fe fe-plus-circle"></i>
                                                </button>
                                                
                                            </td>
									        <td colspan="5"></td>
									    
                                            </tr>
									</tfoot>
								</table>
        					</div>
        					<!-- End Row -->
                              
                        </div>
                    </div>
                </div>
        </div>
<div class="form-group pt-4">
        <button type="button" id="submit-button" type="button" class="btn btn-primary">{{__('admin.Add_StTransHead')}}</button>
         <a  href="{{ route('admin.receive_items.index') }}"
                class="btn btn-info"><i class="fa fa-undo"></i>{{__('admin.exit')}}</a>
</div>
</form>
<!-- End Row -->
	<!-- Large Modal -->
			<div class="modal" id="modaldemo3">
				<div class="modal-dialog modal-lg" role="document">
					<div class="modal-content modal-content-demo">
						<div class="modal-header">
							<h6 class="modal-title">{{__('admin.product_filter')}}</h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
						</div>
						<div class="modal-body">
						    <div class="row">
                                <div class="col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="brand">{{__('admin.brand')}}: </label>
                                        <select name="brand" id="brand" class="form-control select2">
                                            <option></option>
                                            @foreach($brands as $brand)
                                            <option value="{{$brand->id}}">{{session()->get('locale') == 'en' ? $brand->name_en:$brand->name_ar}}</option>
                                            @endforeach
                                        </select>
						            </div>
						        </div>
                                <div class="col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="product_category">{{__('admin.product_category')}}: </label>
                                        <select name="product_category" id="product_category" class="form-control select2">
                                           <option></option>
                                        </select>
						            </div>
						        </div>
                                <div class="col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="product_sub_category">{{__('admin.product_sub_category')}}: </label>
                                        <select name="product_sub_category" id="product_sub_category" class="form-control select2">
                                           <option></option>
                                        </select>
						            </div>
						        </div>
						    </div>
						</div>
					
					</div>
				</div>
			</div>
			<!--End Large Modal -->

@endsection
@section('script')

<script>
        var product_filter=null;
        var products=[];
        var allSelectedProducts = [];
        var locale = "{!! session()->get('locale') !!}";

    $(function() {
        $("#trans-details-row").on("click", ".product_filter", function(e) {
            $('#modaldemo3').modal('show');
            product_filter = $(this);
            console.log(product_filter);
        });
        $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        $("#modaldemo3").on("change", "#brand", function(e) {
            $.ajax({
                url:'{{route("admin.ReceiveItem.getProductCategory")}}',
                type:'POST',
                data:{
                    brand_id:$("#brand").val(),
                },
                success:function(response){
                    $('#product_category').empty();
                    let product_categories = response.product_categories;
                    $('#product_category').append(`<option></option>`);
                    $.each(product_categories, function(index, product_category) {
                    var newOption = new Option(product_category.name, product_category.id, false, false);
                    $('#product_category').append(newOption);
                    });
                    
                },
                errors:function(){
                    alert('error');

                },
            
             
            });
        });
        $("#modaldemo3").on("change", "#product_category", function(e) {
            $.ajax({
                url:'{{route("admin.ReceiveItem.getProductSubCategory")}}',
                type:'POST',
                data:{
                    brand_id:$("#brand").val(),
                    product_category_id:$("#product_category").val(),
                },
                success:function(response){
                    $('#product_sub_category').empty();
                    let product_sub_categories = response.product_sub_categories;
                    $('#product_sub_category').append(`<option></option>`);
                    $.each(product_sub_categories, function(index, product_sub_category) {
                    var newOption = new Option(product_sub_category.name, product_sub_category.id, false, false);
                    $('#product_sub_category').append(newOption);
                });
                    
                },
                errors:function(){
                    alert('error');

                },
            });
        });
        $("#modaldemo3").on("change", "#product_sub_category", function(e) {
            $.ajax({
                url:'{{route("admin.ReceiveItem.getProduct")}}',
                type:'POST',
                data:{
                    brand_id:$("#brand").val(),
                    product_category_id:$("#product_category").val(),
                    product_sub_category_id:$("#product_sub_category").val(),
                },
                success:function(response){
                    let product_id = product_filter.siblings('.product_id');
                        product_id.empty();
                    products = response.products;
                        product_id.append(`<option>Please Select One Product</option>`);
                    $.each(products, function(index, product) {
                    var newOption = `<option 
                                        value="${product.id},${product.code}"
                                        data-product-unit="${product.unit_id}"
                                        data-product-price="${product.price}"
                                        data-retail-price="${product.retail_price}"
                                        data-product-type="${product.type}"
                                        >
                                        ${product.code} - ${product.name_ar}
                                    </option>`;
                    product_id.append(newOption);
                });
                            $('#modaldemo3').modal('hide');

                    
                },
                errors:function(){
                    alert('error');

                },
            });
        });
        
        
        var count = 1;
        $("#trans-details-row").on("change", ".product_id",function () {
            if(allSelectedProducts.includes($(this).val())){
                   Swal.fire({
				title: "{{__('admin.ypu chose this item before')}}",
				type: "warning",
				confirmButtonClass: "btn btn-danger",});
            }else{
            allSelectedProducts.push($(this).val());
            }
            // reset($(this));
            var price = $(this).find("option:selected").data("product-price");
            var price_input = $(this).closest(".end-trans-div").find(".price");
            price_input.val(price);
             var unit_id = $(this).find("option:selected").data("product-unit");
            var unit_input = $(this).closest(".end-trans-div").find(".unit_id");
            unit_input.val(unit_id).trigger('change');
            
            getCurrentBalanceForSelectedProduct($(this));
        });



   


        
        function receive_item_details(count){
    return `<tr class="end-trans-div">
    					<td><button type="button" class="btn btn-danger  btn-sm delete-trans-details-div"><i class="fa fa-trash"></i></button></td>

					<!-- Serial Number -->
                                            <td>
                                                <input 
                                                    class="form-control serial " 
                                                    type="text" 
                                                    readonly 
                                                    name="serial[]" 
                                                    value="${count}" 
                                                    required
                                                >
                                            </td>
                                        
                                            <!-- Product Selector -->
                                            <td>
                                                <div class="d-flex align-items-center" style="position: relative;">
                                                    <select 
                                                        class="form-control custom-select product_id select-sm select2 flex-grow-1" 
                                                        name="product_id[]" 
                                                        required
                                                    >
                                                        <option></option>
                                                        @foreach($products as $product)
                                                            <option 
                                                                value="{{ $product->id . ',' . $product->code }}" 
                                                                data-product-unit="{{ $product->unit_id }}"
                                                                data-product-price="{{ $product->price }}"
                                                                data-retail-price="{{ $product->retail_price }}"
                                                                data-product-type="{{ $product->type }}"
                                                                {{ old('product_id') == $product->id ? 'selected' : null }}
                                                            >
                                                                {{ $product->code . ' - ' . $product->name_ar }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button 
                                                        type="button" 
                                                        class="btn btn-info btn-sm ml-2 product_filter"
                                                    >
                                                        <i class="fas fa-filter"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        
                                            <!-- Unit Selector -->
                                            <td>
                                            <div style="position: relative;">
                                                <select 
                                                    class="form-control custom-select unit_id select-sm select2" 
                                                    name="unit_id[]" 
                                                    required
                                                >
                                                <option></option>
                                                    @foreach($units as $unit)
                                                        <option 
                                                            value="{{ $unit->id }}" 
                                                            {{ old('unit_id') == $unit->id ? 'selected' : null }}
                                                        >
                                                            {{ $unit->name_ar }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                </div>
                                            </td>
                                        
                                            <!-- Quantity -->
                                            <td>
                                                <input 
                                                    type="number" 
                                                    step="1" 
                                                    min="1" 
                                                    class="form-control text-right quantity " 
                                                    name="quantity[]" 
                                                    value="{{ old('quantity',1) }}" 
                                                    required
                                                >
                                            </td>
                                        <td>
                                            <input 
                                                type="number"
                                                class="form-control" 
                                                name="price[]" 
                                                step="0.01"
                                                rows="1" 
                                                value="0"
                                            >
                                        </td>
                                            <!-- Notes -->
                                            <td>
                                                <textarea 
                                                    class="form-control note" 
                                                    name="note[]" 
                                                    rows="1"
                                                ></textarea>
                                            </td>
				</tr>`;}
              $("table").on('click', '#add-trans-details-div', function (e) {
                  count++;
                 e.preventDefault();
                $('#trans-details-row').append(receive_item_details(count));
                $('.select2').select2({
            		placeholder: 'Choose one',
            		searchInputPlaceholder: 'Search',
            // 		 width: '80%',
            		 maximumSelectionLength: Infinity,
            		 closeOnSelect: true,
                     
            	});
            	var pro = $('.product_id').last();
            
                if(products.length !=0){
                    
                    pro.empty();
                }
                pro.append(`<option>Please Select One Product</option>`);
              $.each(products, function(index, product) {
               
                            var newOption = `<option 
                                        value="${product.id},${product.code}"
                                        data-product-unit="${product.unit_id}"
                                        data-product-price="${product.price}"
                                        data-retail-price="${product.retail_price}"
                                        data-product-type="${product.type}"
                                        >
                                        ${product.code} - ${product.name_ar}
                                    </option>`;
                        pro.append(newOption);
                    });
            });
           $("#trans-details-row").on('click', '.delete-trans-details-div', function (e) {
            e.preventDefault();
            $(this).parents('.end-trans-div').remove();
            //  calculate();
        });
       

       
        $("#invoice_number").on("change",function(){
            var serial = $(this);
            $.ajax({
                url: "{{route('admin.receive_item.checkInvoiceNumberHead')}}",
                type: "get",
                data: {
                    // _token: $("meta[name=csrf-token]").attr("content"),
                    serial: serial.val(),
                },
                success: function(response){
                    if(response.message == '0'){
                        serial.val("");
                          Swal.fire({
            				title: "{{__('admin.Please write unique invoice Number.')}}",
            				type: "warning",
            				confirmButtonClass: "btn btn-danger",});
                        
                    }else{
                        
                    }
                }
            });
        });
        
        // $('.form-control').keypress(function (e) {
        $('form').on('keypress', '.form-control', function (e) {
        // Check if the pressed key is Enter (key code 13)
        if (e.which === 13) {
          // Prevent the default behavior of the Enter key (form submission)
          e.preventDefault();

          // Find the index of the current input field
          var index = $('.form-control').index(this);

          if (index === $('.form-control').length - 1) {
            // Show an alert indicating that it's the last input field
            count++;
             $('#trans-details-row').append(receive_item_details(count));
                $('select').select2();
                 $('.form-control').eq(index + 1).focus();
          } else {
            // Focus on the next input field
            $('.form-control').eq(index + 1).focus();
          }
        }
      });
   
    
 
        let stores = {!! $stores->toJson() !!};
        let vendors = {!! $vendors->toJson() !!};
        let clients = {!! $clients->toJson() !!};
        let employees = {!! $employees->toJson() !!};

      

        let to_vendor="{{__('admin.to vendor')}}"
        let from_vendor="{{__('admin.from vendor')}}"
        let to_store="{{__('admin.to store')}}"
        let from_store="{{__('admin.from store')}}"
         let to_client="{{__('admin.to_client')}}"
        let from_client="{{__('admin.from_client')}}"
         let to_employee="{{__('admin.to_employee')}}"
        let from_employee="{{__('admin.from_employee')}}"
        
        $("#type").on("change",function(){
             if($(this).val() == "receive_item"){
                $("#labeltextvendor").text(from_vendor);
                $("#labeltextstore").text(to_store);
                $(".to_type_label").text("{{__('admin.from_type')}} :");
            }else if($(this).val() == "return_item"){
                $("#labeltextvendor").text(to_vendor);
                $("#labeltextstore").text(from_store);
                $(".to_type_label").text("{{__('admin.towho')}} :");
            }else if($(this).val() == "purchase_order"){
                 $("#labeltextvendor").text(from_vendor);
                $("#labeltextstore").text(to_store);
                $(".to_type_label").text("{{__('admin.fromwho')}} :");
            }
        });
        $("#towho").on("change",function(){
            //$("#receipt_assets").addClass('d-none');
             if($(this).val() == "store"){
                if($("#type").val() == "receive_item"){
                $("#labeltextvendor").text(from_store);
                }else if($("#type").val() == "return_item"){
                 $("#labeltextvendor").text(to_store);

                }else if($("#type").val() == "purchase_order"){
                 $("#labeltextvendor").text(from_store);
                 $("#labeltextstore").text(to_store);

                }
              $('option', $("#vendor_or_store_id")).remove();
            $("#vendor_or_store_id").append($('<option></option>').val('').html(''));

                 $.each(stores, function (val, store) {
                        $("#vendor_or_store_id").append($('<option></option>').val(store.id+",Modules\\Store\\Entities\\Store").html(locale == 'ar' ? (store.code +' - '+store.name_ar) : (store.code +' - '+store.name_en)));
                    });

            }else if($(this).val() == "vendor"){
                if($("#type").val() == "receive_item"){
                $("#labeltextvendor").text(from_vendor);
                }else if($("#type").val() == "return_item"){
                 $("#labeltextvendor").text(to_vendor);

                }else if($("#type").val() == "purchase_order"){
                     $("#labeltextvendor").text(from_vendor);
                 $("#labeltextstore").text(to_store);
                }
                  $('option', $("#vendor_or_store_id")).remove();
                $("#vendor_or_store_id").append($('<option></option>').val('').html(''));

                 $.each(vendors, function (val, vendor) {
                        $("#vendor_or_store_id").append($('<option></option>').val(vendor.id+",Modules\\ReceivableAndPayable\\Entities\\Client").html(locale == 'ar' ? (vendor.code +' - '+vendor.name_ar) : (vendor.code +' - '+vendor.name_en)));
                    });

            }else if($(this).val() == "employee"){
                //$("#receipt_assets").removeClass('d-none');
                if($("#type").val() == "receive_item"){
               $("#labeltextvendor").text(from_employee);
                }else if($("#type").val() == "return_item"){
                 $("#labeltextvendor").text(to_employee);

                }else if($("#type").val() == "purchase_order"){
                    $("#labeltextvendor").text(from_employee);
                 $("#labeltextstore").text(to_store);

                }
                  $('option', $("#vendor_or_store_id")).remove();
                $("#vendor_or_store_id").append($('<option></option>').val('').html(''));

                 $.each(employees, function (val, employee) {
                        $("#vendor_or_store_id").append($('<option></option>').val(employee.id+",Modules\\Hr\\Entities\\Employee").html(locale == 'ar' ? (employee.code +' - '+employee.name_ar) : (employee.code +' - '+employee.name_en)));
                    });
            }
                       else{
                if($("#type").val() == "receive_item"){
                $("#labeltextvendor").text(from_client);
                }else if($("#type").val() == "return_item"){
                 $("#labeltextvendor").text(to_client);

                }else if($("#type").val() == "purchase_order"){
                    $("#labeltextvendor").text(from_client);
                 $("#labeltextstore").text(to_store);

                }
                  $('option', $("#vendor_or_store_id")).remove();
                $("#vendor_or_store_id").append($('<option></option>').val('').html(''));

                 $.each(clients, function (val, client) {
                        $("#vendor_or_store_id").append($('<option></option>').val(client.id+",Modules\\ReceivableAndPayable\\Entities\\Client").html(locale == 'ar' ? (client.code +' - '+client.name_ar) : (client.code +' - '+client.name_en)));
                    });

                
            }
            
           
                    
                });
        $("#type").on("change",function(){
            var type=$("#type").val();
            if(type != 'purchase_order'){
                $("#receipt_assets").removeClass('d-none');
            }else{
                $("#receipt_assets").addClass('d-none');
            }
            var invoice_number = $("#invoice_number");
            $.ajax({
                url: "{{route('admin.receive_item.get_latest_mov_num')}}",
                type: "get",
                data: {
                    // _token: $("meta[name=csrf-token]").attr("content"),
                    type: $("#type").val(),
                },
                success: function(response){
                        invoice_number.val(response.latest_number);
                       
                }
            });
             
        });
    function getCurrentBalanceForSelectedProduct(product_id){
        
                    let product_type = product_id.find("option:selected").data("product-type");
                    let quantity = product_id.closest(".end-trans-div").find(".quantity");

                if($("#type").val() == "return_item" && product_type !== 'service'){
                     $.ajax({
                    url: "{{ route('admin.st_trans_head.getCurrentBalanceForSelectedProduct') }}",
                    type: "get",
                    data: {
                        // _token: $("meta[name=csrf-token]").attr("content"),
                        product_id: product_id.val(),
                        store_id: $("#store_id").val(),
                    },
                    success: function(response) {
                        console.log(response);
                            quantity.attr('max',response.current_balance);
                     
                    }
                });
                }else{
                    quantity.removeAttr('max');
                    quantity.attr('min', 1);
                    quantity.val(1);
                }
            }
            

         $('#trans-details-row').on('input','.quantity', function () {
                checkQuantity($(this));
               
            });
              $("#submit-button").on("click", function (event) {
            event.preventDefault(); // Prevent default form submission
        
            // Reset validation state
            let isValid = true;
        
            // Validate required inputs and select elements
            isValid = validateRequiredFields();
            
            // Validate quantities if required fields are valid
            if (isValid) {
                isValid = validateQuantities();
            }
        
            // Submit the form if all validations pass
            if (isValid) {
                   let form = $('form');
                
                // Disable the submit button
                let submitButton = form.find('button[type="button"]');
                submitButton.prop('disabled', true);
                $("form").submit();
            }
        });

    function validateRequiredFields() {
        let isValid = true;
    
        $("form").find('input[required], select[required]').each(function () {
            const elementValue = $(this).val();
    
            // Check if the field is empty or unselected
            if (!elementValue || (this.tagName.toLowerCase() === 'select' && elementValue === '')) {
                 Swal.fire({
                    title: "{{__('admin.Please fill in all required fields.')}}",
                    type: "warning",
                    confirmButtonClass: "btn btn-danger",
                });
    
                isValid = false;
                return false; // Exit the loop early
            }
        });
          
        return isValid;
    }
    function validateQuantities() {
                let isValid = true;
            
                $("#trans-details-row .quantity").each(function () {
                    if (!checkQuantity($(this))) {
                        isValid = false;
                        return false; // Exit the loop early if any quantity is invalid
                    }
                });
            
                return isValid;
            }
    function checkQuantity(qty) {
            const value = parseFloat(qty.val());
            const max = parseFloat(qty.attr('max'));
            const min = parseFloat(qty.attr('min'));
              if (value == 0) {
                         Swal.fire({
                            title: `{{__('admin.Value should exceed')}} ${0}`,
                            type: "warning",
                            confirmButtonClass: "btn btn-danger",
                        });
                        qty.val(1);
                        return false;
                    }
            // If value is below min
            if (value < min) {
                qty.val(min); // Reset to minimum value
                qty.addClass('text-danger');
                 Swal.fire({
                    title: `{{__('admin.balance not allwed')}}`,
                    type: "warning",
                    confirmButtonClass: "btn btn-danger",
                });
                return false;
            }
        
            // If value exceeds max
            if (value > max) {
                qty.val(max); // Reset to maximum value
                qty.addClass('text-danger');
                 Swal.fire({
                    title: `{{__('admin.balance not allwed')}}`,
                    type: "warning",
                    confirmButtonClass: "btn btn-danger",
                });
                return false;
            }
        
            // Clear error styles if valid
            qty.removeClass('text-danger');
            return true;
        }
            
            
    	$('.fc-datepicker').datepicker({
		showOtherMonths: true,
		selectOtherMonths: true,
// 		 dateFormat: 'dd-mm-yy'
		 dateFormat: 'yy-mm-dd'
	}); 

    });

</script>
<!-- Data Table js -->
<script src="{{asset('public/backend/assets/plugins/datatable/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('public/backend/assets/plugins/datatable/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('public/backend/assets/js/table-data.js')}}"></script>
<script src="{{asset('public/backend/assets/plugins/datatable/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('public/backend/assets/plugins/datatable/fileexport/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('public/backend/assets/plugins/datatable/fileexport/buttons.bootstrap4.min.js')}}"></script>
<script src="{{asset('public/backend/assets/plugins/datatable/fileexport/jszip.min.js')}}"></script>
<script src="{{asset('public/backend/assets/plugins/datatable/fileexport/pdfmake.min.js')}}"></script>
<script src="{{asset('public/backend/assets/plugins/datatable/fileexport/vfs_fonts.js')}}"></script>
<script src="{{asset('public/backend/assets/plugins/datatable/fileexport/buttons.html5.min.js')}}"></script>
<script src="{{asset('public/backend/assets/plugins/datatable/fileexport/buttons.print.min.js')}}"></script>
<script src="{{asset('public/backend/assets/plugins/datatable/fileexport/buttons.colVis.min.js')}}"></script>
@endsection
