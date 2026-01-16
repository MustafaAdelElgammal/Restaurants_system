@extends('admin::layouts.admin')
@section('style')
<style>
.select2{
    width:100% !important;
}
</style>

@endsection
@section('content')
<!-- Row -->
<div class="card custom-card" id="tab">
	<div class="card-body">
		<div>
		
		</div>
			<div class="example">
				<div class="border">
					<div class="bg-gray-300 nav-bg">
						<nav class="nav nav-tabs">
							<a class="nav-link active" data-toggle="tab" href="#tabCont1">{{__('admin.Product')}}</a>
							<a class="nav-link" id="linktabCont2" data-toggle="tab" href="#tabCont2">{{__('admin.store')}}</a>
						</nav>
					</div>

                            <form action="{{ route('admin.products.store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="card-body tab-content">
                                    <div class="tab-pane active show" id="tabCont1">
                                        <div class="row">
                                            
                                            <div class="col-4">
                                                <div class="form-group">
                                                    <label for="code">{{__('admin.code')}}: <span class="tx-danger"></span></label>
                                                    <input type="text" id="code" readonly name="code" value="{{ old('code') }}" class="form-control" >
                                                    @error('code')<span class="text-danger">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                              <div class="col-4">
                                                <label for="type">{{__('admin.type')}}: <span class="tx-danger">*</span></label>
                                                <select name="type" id="type" class="form-control select2">
                                                    <option value="product" {{ old('type') == "product" ? 'selected' : null }}>{{__('admin.product')}}</option>
                                                    <option value="service" {{ old('type') == "service" ? 'selected' : null }}>{{__('admin.service')}}</option>
                                                    <option value="material" {{ old('type') == "material" ? 'selected' : null }}>{{__('admin.material')}}</option>
                                                    <option value="intermediate_product" {{ old('type') == "intermediate_product" ? 'selected' : null }}>{{__('admin.intermediate_product')}}</option>
                                                </select>
                                                @error('type')<span class="text-danger">{{ $message }}</span>@enderror
                                            </div>
                                             <div class="col-4">
                                                <label for="company_id">{{__('admin.Company')}}: <span class="tx-danger">*</span></label>
                                                <select name="company_id" id="company_id" class="form-control select2">
                                                    @foreach($companies as $key => $company)
        
                                                    <option value="{{$company->id}}" {{ old('company_id') == $company->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $company->name_ar :  $company->name_en}}</option>
                                                    @endforeach
        
                                                </select>
                                                @error('company_id')<span class="text-danger">{{ $message }}</span>@enderror
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="name_en">{{__('admin.name_en')}}: <span class="tx-danger">*</span></label>
                                                    <input type="text" name="name_en" value="{{ old('name_en') }}" class="form-control" required>
                                                    @error('name_en')<span class="text-danger">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="name_ar">{{__('admin.name_ar')}}: <span class="tx-danger">*</span></label>
                                                    <input type="text" name="name_ar" value="{{ old('name_ar') }}" class="form-control" required>
                                                    @error('name_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <label for="brand_id">{{__('admin.brand')}}: <span class="tx-danger">*</span></label>
                                                <select name="brand_id" id="brand_id" class="form-control select2">
                                                    <option></option>
                                                    @foreach($brands as $key => $brand)
        
                                                    <option value="{{$brand->id}}" {{ old('brand_id') == $brand->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $brand->name_ar :  $brand->name_en}}</option>
                                                    @endforeach
        
                                                </select>
                                                @error('brand_id')<span class="text-danger">{{ $message }}</span>@enderror
                                            </div>
                                              <div class="col-4">
                                                <label for="product_category_id">{{__('admin.product_category')}}: <span class="tx-danger">*</span></label>
                                                <select name="product_category_id" id="product_category_id" class="form-control select2">
                                                    <option></option>
                                                    @foreach($product_categories as $key => $product_category)
        
                                                    <option value="{{$product_category->id}}" {{ old('product_category_id') == $product_category->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $product_category->name_ar :  $product_category->name_en}}</option>
                                                    @endforeach
        
                                                </select>
                                                @error('product_category_id')<span class="text-danger">{{ $message }}</span>@enderror
                                            </div>
                                            <div class="col-4">
                                                <label for="product_sub_category_id">{{__('admin.ProductSubCategory')}}: <span class="tx-danger">*</span></label>
                                                <select name="product_sub_category_id" id="product_sub_category_id" class="form-control select2">
                                                <option></option>
                                                    @foreach($product_sub_categories as $key => $product_sub_category)
                                                        <option value="{{$product_sub_category->id}}" >{{session()->get('locale')=='ar' ? $product_sub_category->name_ar : $product_sub_category->name_en}}</option>
                                                    @endforeach
        
                                                </select>
                                                @error('product_sub_category_id')<span class="text-danger">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="row">
                                               <div class="col-4">
                                                <label for="unit_id">{{__('admin.Unit')}}: <span class="tx-danger">*</span></label>
                                                <select name="unit_id" id="unit_id" class="form-control select2">
                                                    @foreach($units as $key => $unit)
        
                                                    <option value="{{$unit->id}}" {{ old('unit_id') == $unit->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $unit->name_ar :  $unit->name_en}}</option>
                                                    @endforeach
        
                                                </select>
                                                @error('unit_id')<span class="text-danger">{{ $message }}</span>@enderror
                                            </div>
                                        
                                            <div class="col-4">
                                                <div class="form-group">
                                                    <label for="unit_parameter">{{__('admin.unit_parameter')}}: <span class="tx-danger">*</span></label>
                                                    <input type="text" name="unit_parameter" value="{{ old('unit_parameter',1) }}" class="form-control" required>
                                                    @error('unit_parameter')<span class="text-danger">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <label for="unit_parameter_id">{{__('admin.unit parameter id')}}: <span class="tx-danger">*</span></label>
                                                <select name="unit_parameter_id" id="unit_parameter_id" class="form-control select2">
                                                    @foreach($units as $key => $unit)
        
                                                    <option value="{{$unit->id}}" {{ old('unit_parameter_id') == $unit->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $unit->name_ar :  $unit->name_en}}</option>
                                                    @endforeach
        
                                                </select>
                                                @error('unit_parameter_id')<span class="text-danger">{{ $message }}</span>@enderror
                                            </div>
                                       
                                         
                                            </div>
                                        <div class="row" id="hideIfService">
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label for="min_quantity">{{__('admin.min_quantity')}}: <span class="tx-danger"></span></label>
                                                        <input type="text" name="min_quantity" id="min_quantity"  value="{{ old('min_quantity') }}" class="form-control" required>
                                                        @error('min_quantity')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label for="max_quantity">{{__('admin.max_quantity')}}: <span class="tx-danger"></span></label>
                                                        <input type="text" name="max_quantity" id="max_quantity"  value="{{ old('max_quantity') }}" class="form-control" required>
                                                        @error('max_quantity')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                 <div class="col-3">
                                                    <div class="form-group">
                                                        <label for="reorder_quantity">{{__('admin.reorder_quantity')}}: <span class="tx-danger"></span></label>
                                                        <input type="text" name="reorder_quantity" id="reorder_quantity"  value="{{ old('reorder_quantity') }}" class="form-control" required>
                                                        @error('reorder_quantity')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                            
                                               
                                               
                                            </div>
                                        <div class="row">
                                            
                                            
                                            <div class="col-3">
                                                <div class="form-group">
                                                    <label for="price">{{__('admin.price')}}: <span class="tx-danger">*</span></label>
                                                    <input type="text" id="price" name="price" value="{{ old('price') }}" class="form-control" required>
                                                    @error('price')<span class="text-danger">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                               <div class="col-3">
                                                <div class="form-group">
                                                    <label for="retail_price">{{__('admin.retail_price')}}: <span class="tx-danger"></span></label>
                                                    <input type="text" name="retail_price"  id="retail_price" value="{{ old('retail_price') }}" class="form-control" required>
                                                    @error('retail_price')<span class="text-danger">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div class="form-group">
                                                    <label for="average_purchase_price">{{__('admin.average_purchase_price')}}: <span class="tx-danger"></span></label>
                                                    <input type="text" name="average_purchase_price" value="{{ old('average_purchase_price') }}" class="form-control" required>
                                                    @error('average_purchase_price')<span class="text-danger">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div class="form-group">
                                                    <label for="minimum_selling_quantity">{{__('admin.minimum_selling_quantity')}}: <span class="tx-danger">*</span></label>
                                                    <input type="text" name="minimum_selling_quantity" value="{{ old('minimum_selling_quantity') }}" class="form-control" required>
                                                    @error('minimum_selling_quantity')<span class="text-danger">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <label for="status">{{__('admin.Status')}}: <span class="tx-danger">*</span></label>
                                                <select name="status" class="form-control select2">
                                                   <option value="1" selected>{{__('admin.Active')}}</option>
                                                    <option value="0" >{{__('admin.Inactive')}}</option>
                                                </select>
                                                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                            </div>
                                            
                                        </div>
                                        <div class="row pt-4">
                                            <div class="col-12">
                                                <label for="image">{{__('admin.image')}}: <span class="tx-danger"></span></label>
                                                <br>
                                                <div class="file-loading">
                                                    <input type="file" name="image[]" id="image" class="file-input-overview" accept="image/" multiple>
                                                    <span class="form-text text-muted">image width should be 500px x 500px</span>
                                                    @error('image')<span class="text-danger">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                              
                                    </div>
                                   <div class="tab-pane" id="tabCont2">
                                        <div class="table-responsive">
                                            <table class="table table-bordered" id="storeTable">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('admin.store_id') }} <span class="tx-danger">*</span></th>
                                                        <th>{{ __('admin.start_quantity') }} <span class="tx-danger">*</span></th>
                                                        <th>{{ __('admin.current_balance') }} <span class="tx-danger"></span></th>
                                                        <th>{{ __('admin.edit') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                     @foreach($stores as $g_store)
                                                    <tr>
                                                        <td>
                                                            <select name="store_ids[]" readonly class="form-control select2 store_id" required>
                                                                @foreach($stores as $store)
                                                                <option value="{{ $store->id }}" {{$g_store->id == $store->id ? 'selected' : ''}}>
                                                                    {{ $store->id . ' - ' . $store->name_en . ' - ' . $store->name_ar }}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                            @error('store_id')<span class="text-danger">{{ $message }}</span>@enderror
                                                        </td>
                                                        <td>
                                                            <input type="number" min="0" id="start_quantity" name="start_quantity[]" 
                                                                   value="{{ old('start_quantity', 0) }}" class="form-control">
                                                            @error('start_quantity')<span class="text-danger">{{ $message }}</span>@enderror
                                                        </td>
                                                        <td>
                                                            <input type="number" min="0" id="current_balance" readonly 
                                                                   value="{{ old('current_balance', 0) }}" class="form-control current_balance">
                                                            @error('current_balance')<span class="text-danger">{{ $message }}</span>@enderror
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn ripple btn-danger deletenewrow">
                                                                <i class="fe fe-trash"></i>
                                                            </button>
                                                        </td>
                                                        
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                    <td>
                                                        {{__('admin.total')}}
                                                    </td>
                                                    <td>
                                                    </td>
                                                    <td>
                                                        <input type="number"id="total_current_balance" readonly value="0" class="form-control">
                                                    </td>
                                                    <td>
                                                        <button type="button" id="addnewrow" class="btn ripple btn-info">
                                                            <i class="fe fe-plus-circle"></i>
                                                        </button>
                                                        </td>
                                                        </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                 
                                <div class="form-group pt-4">
                                    <button type="submit" class="btn btn-primary">{{__('admin.Add_Product')}}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Row -->


@endsection
@section('script')
<!-- Select2 js-->
<script src="{{asset('backend/assets/plugins/select2/js/select2.min.js')}}"></script>

<!-- Form-layouts-->
<script src="{{asset('backend/assets/js/form-layouts.js')}}"></script>
<!-- Form-elements js-->
<script src="{{asset('backend/assets/js/advanced-form-elements.js')}}"></script>

<script>
    $(function() {
        let originalStores = {!! $stores->toJson() !!};

        function getAvailableStores() {
            let selectedStores = $(".store_id").map(function () {
                return $(this).val();
            }).get();
        
            return originalStores.filter(store => !selectedStores.includes(store.id.toString()));
        }
         function totalCurrentBalance() {
            let total_current_balance = 0;
        
            $(".current_balance").each(function () {
                let value = parseFloat($(this).val()) || 0; // Parse value or default to 0 if invalid
                total_current_balance += value;
            });
        
            return total_current_balance;
        }
        
        $("#storeTable").on("click", "#addnewrow", function () {
            let availableStores = getAvailableStores();
            if (availableStores.length === 0) {
                alert('No store available');
                return;
            }
        
            let newRow = `
                <tr>
                    <td>
                        <select name="store_ids[]" class="form-control select2 store_id" required>`;
            availableStores.forEach(store => {
                newRow += `<option value="${store.id}">${store.id} - ${store.name_en} - ${store.name_ar}</option>`;
            });
            newRow += `</select>
                    </td>
                    <td>
                        <input type="number" min="0" name="start_quantity[]" value="0" class="form-control">
                    </td>
                    <td>
                        <input type="number" min="0" readonly value="0" class="form-control current_balance">
                    </td>
                    <td>
                        <button type="button" class="btn ripple btn-danger deletenewrow">
                            <i class="fe fe-trash"></i>
                        </button>
                    </td>
                </tr>`;
            $("#storeTable tbody").append(newRow);
            totalCurrentBalance();
            $(".select2").select2(); // Reinitialize select2 for new rows
        });
        
        $("#storeTable").on("click", ".deletenewrow", function () {
            $(this).closest("tr").remove();
            totalCurrentBalance();
        });

         
        $("#type").on("change",function(){
            
            if($(this).val() == 'service'){
                $("#linktabCont2").hide();
                $("#hideIfService").hide();
                    $("#min_quantity").prop('disabled', true);
                    $("#max_quantity").prop('disabled', true);
                    $("#reorder_quantity").prop('disabled', true);
                    $("#current_balance").prop('disabled', true);
            }else{
                $("#linktabCont2").show();
                $("#hideIfService").show();
                 $("#min_quantity").prop('disabled', false);
                    $("#max_quantity").prop('disabled', false);
                    $("#reorder_quantity").prop('disabled', false);
                    $("#current_balance").prop('disabled', false);

            }
        });
     
        	var retail_sales_percentage = {{$configration->retail_sales_percentage}};
    	
    	$("#price").on('change',function(){
    	    let price = parseFloat($("#price").val());
    	     $("#retail_price").val( price + (price *(retail_sales_percentage/100)));
	    	});
	    	$.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
	    	$("#brand_id").on("change", function(e) {
                $.ajax({
                    url: '{{ route('admin.ReceiveItem.getProductCategory') }}',
                    type: 'POST',
                    data: {
                        brand_id: $("#brand_id").val(),
                    },
                    success: function(response) {
                        $('#product_category_id').empty();
                        let product_categories = response.product_categories;
                        $('#product_category_id').append(`<option></option>`);
                        $.each(product_categories, function(index, product_category) {
                            var newOption = new Option(product_category.name,
                                product_category.id, false, false);
                            $('#product_category_id').append(newOption);
                        });

                    },
                    errors: function() {
                        alert('error');

                    },


                });
            });
            $("#product_category_id").on("change", function(e) {
                $.ajax({
                    url: '{{ route('admin.ReceiveItem.getProductSubCategory') }}',
                    type: 'POST',
                    data: {
                        brand_id: $("#brand_id").val(),
                        product_category_id: $("#product_category_id").val(),
                    },
                    success: function(response) {
                        $('#product_sub_category_id').empty();
                        let product_sub_categories = response.product_sub_categories;
                        $('#product_sub_category_id').append(`<option></option>`);
                        $.each(product_sub_categories, function(index, product_sub_category) {
                            var newOption = new Option(product_sub_category.name,
                                product_sub_category.id, false, false);
                            $('#product_sub_category_id').append(newOption);
                        });

                    },
                    errors: function() {
                        alert('error');

                    },
                });
            });
            $("#image").fileinput({
            theme: "fas"
            , maxFileCount: 5
            , allowedFileTypes: ['image']
            , showCancel: true
            , showRemove: true
            , showUpload: false
            , overwriteInitial: false
        });
    });

</script>

@endsection
