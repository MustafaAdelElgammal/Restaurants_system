@extends('layouts.dashboard')
@section('style')
<style>
    .top-select .select2{
        width:100%!important;
    }
    .serial{
        width:50px!important;
    }
    .select2{
        width:100%!important;
    }
    .product_id{
        width:80% !important;
    }
    .unit_id{
        width:120px!important;
    }
     .quantity{
        width:50px!important;
    }
    .price{
        width:75px!important;
    }
    .total_value{
        width:75px !important;
    }
    .discount{
        width:75px;
    }
    .tax{
        width:75px;
    }
    .total_invoice{
        width:90px !important;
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
<form action="{{ route('admin.st_trans_heads.store') }}" class="needs-validation" method="post" enctype="multipart/form-data">
@csrf

<div class="row">
    <div class="col-lg-12 col-md-12">
        
        <div class="card custom-card">
            <div class="card-body">
                <div>
                    <h6 class="card-title mb-1">{{__('admin.StTransHead')}}</h6>
                    
                </div>
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                          <div class="card-body">
                                 <div class="row top-select">
                                     <div class="col-3">
                                         <div class="form-group">
                                            <!--<label for="company_id">{{__('admin.Company')}}: </label>-->
                                            <p class="mg-b-10">{{__('admin.Company')}}: </p>
                                            <select name="company_id_head" id="company_id" class="form-control select2">
                                                @foreach($companies as $key => $company)
    
                                                <option value="{{$company->id}}" {{ old('company_id',$st_trans_head->company_id) == $company->id ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $company->name_ar : $company->name_en}}</option>
                                                @endforeach
    
                                            </select>
                                            @error('company_id')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group">
                                            <!--<label for="branch_id">{{__('admin.branch')}}: </label>-->
                                            <p class="mg-b-10">{{__('admin.branch')}}: </p>
                                            <select name="branch_id_head" id="branch_id" class="form-control select2">
                                                @foreach($branches as $key => $branch)
    
                                                <option value="{{$branch->id}}" {{ old('branch_id',$st_trans_head->branch_id) == $branch->id ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $branch->name_ar : $branch->name_en}}</option>
                                                @endforeach
    
                                            </select>
                                            @error('branch_id')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                        </div>
                                           <div class="col-2">
                                            <div class="mg-b-20">
                                                <label for="date_to">{{__('admin.date_to')}}</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text">
                                                            <i class="fe fe-calendar lh--9 op-6"></i>
                                                        </div>
                                                    </div>
                                                    
                                                    <input name="date_head" id="date_head" value="{{ old('date_head',date('Y-m-d')) }}" class="form-control fc-datepicker " placeholder="MM/DD/YYYY" type="text" required>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="col-2">
                                            <div class="mg-b-20">
                                                <label for="due_date">{{__('admin.due_date')}}</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text">
                                                            <i class="fe fe-calendar lh--9 op-6"></i>
                                                        </div>
                                                    </div>
                                                    
                                                    <input name="due_date" id="due_date" value="{{ old('due_date',$st_trans_head->date ?? date('Y-m-d')) }}" class="form-control fc-datepicker " placeholder="MM/DD/YYYY" type="text" required>
                                                </div>
                                            </div>
                                        </div>
                                       
                                        <div class="col-2">
                                            <div class="form-group">
                                            <!--<label for="acc_currency_id">{{__('admin.acc_currency_id')}}: </label>-->
                                            <p class="mg-b-10">{{__('admin.acc_currency_id')}}: </p>
                                            <select name="acc_currency_id"  class="form-control select2">
                                                @foreach($acc_currencies as $key => $currency)
    
                                                <option value="{{$currency->id}}" {{ old('acc_currency_id',$st_trans_head->acc_currency_id) == $currency->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $currency->name_ar :  $currency->name_en}}</option>
                                                @endforeach
    
                                            </select>
                                            @error('acc_currency_id')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                        </div>
                                    <div class="col-6">
                                     <div class="row">
                                     <div class="col-6">
                                          <div class="form-group">
                                            <label for="trans_type" >{{__('admin.trans_type')}}: </label>
                                            <!--<p class="mg-b-10">{{__('admin.trans_type')}}: </p>-->
                                            <select name="trans_type_head" id="trans_type" class="form-control select2">
                                                <option></option>
                                                <option value="invoice" {{ old('trans_type',$st_trans_head->trans_type)  =='invoice' ? 'selected' : '' }} >{{__('admin.client_invoice')}}</option>
                                                <option value="return_client_invoice" {{ old('trans_type',$st_trans_head->trans_type) == 'return_client_invoice' ? 'selected' : '' }}>{{__('admin.return_client_invoice')}}</option>
                                            </select>
                                            @error('trans_type')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                     </div>
                                     <div class="col-6">
                                          <div class="form-group">
                                            <label for="type" >{{__('admin.type_head')}}: </label>
                                            <!--<p class="mg-b-10">{{__('admin.type_head')}}: </p>-->
                                            <select name="type_head" id="type_head" class="form-control select2">
                                                <option></option>
                                                <option value="sales" {{ old('type_head',$st_trans_head->type) == 'sales' ? 'selected' : '' }}>{{__('admin.sales')}}</option>
                                                <option value="purchases" {{ old('type_head',$st_trans_head->type)  =='purchases' ? 'selected' : '' }} >{{__('admin.purchases')}}</option>
                                            </select>
                                            @error('type_head')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                     </div>
                                     
                                     </div>
                                     <div class="form-group">
                                            <label for="invoice_number">{{__('admin.invoice_number')}}: </label>
                                            <input type="text" name="invoice_number" id="invoice_number" value="{{ old('invoice_number') }}" class="form-control" required>
                                            @error('invoice_number')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="form-group">
                                        <label for="client_type">{{__('admin.client_type')}}: </label>
                                        <!--<p class="mg-b-10">{{__('admin.trans_type')}}: </p>-->
                                        <select name="client_type" id="client_type" class="form-control select2">
                                            <option></option>
                                            <option value="client" {{ old('client_type',$st_trans_head->client_type) == 'client' ? 'selected' : '' }}>{{__('admin.client')}}</option>
                                            <option value="vendor" {{ old('client_type',$st_trans_head->client_type) == 'vendor' ? 'selected' : '' }}>{{__('admin.vendor')}}</option>
                                            <option value="other" {{ old('client_type',$st_trans_head->client_type) == 'other' ? 'selected' : '' }}>{{__('admin.other')}}</option>
                                        </select>
                                        @error('client_type')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>   
                                         <div class="form-group">
                                            <label for="client_id" id="labeltextclient">{{$st_trans_head->trans_type  =='client_invoice' ? __('admin.to client') :  __('admin.from client')}}: </label>
                                            <!--<p class="mg-b-10">{{__('admin.client_id')}}: </p>-->
                                            <select name="client_id" id="client_id"  class="form-control select2">
                                                
    
                                            </select>
                                            @error('client_id')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div> 
                                           <div class="form-group">
                                            <label for="store_id" id="labeltextstore">{{$st_trans_head->trans_type  =='return_client_invoice' ? __('admin.to store') :  __('admin.from store')}}: </label>
                                            <!--<p class="mg-b-10">{{__('admin.store')}}: </p>-->
                                            <select name="store_id"  class="form-control select2">
                                                <option></option>
                                                @foreach($stores as $key => $store)
    
                                                <option value="{{$store->id}}" {{ old('store_id',$st_trans_head->store_id) == $store->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $store->name_ar :  $store->name_en}}</option>
                                                @endforeach
    
                                            </select>
                                            @error('store_id')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                         
                                         <div class="form-group" style="display:none">
                                            <!--<label for="status">{{__('admin.Status')}}: </label>-->
                                            <p class="mg-b-10">{{__('admin.Status')}}: </p>
                                            <select name="status_head" class="form-control select2">
                                                <option value="1" {{ old('status',$st_trans_head->status)  == 1 ? 'selected' : null }} selected>{{__('admin.Active')}}</option>
                                                <option value="0" {{ old('status',$st_trans_head->status)  == 0 ? 'selected' : null }}>{{__('admin.Inactive')}}</option>
                                            </select>
                                            @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                   
                                      </div>   
                                    <div class="col-6">
                                        
                                         
                                      
                                        <div class="form-group">
                                            <label for="total_value_head">{{__('admin.total_value_head')}}: </label>
                                            <input  readonly name="total_value_head" id="total_value_head" value="{{ old('total_value_head',number_format($st_trans_head->total_value,2)) }}" class="form-control text-right" required>
                                            @error('total_value_head')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    
                                    <div class="form-group">
                                            <label for="total_discount_head">{{__('admin.total_discount_head')}}: </label>
                                            <input  readonly name="total_discount_head" id="total_discount_head" value="{{ old('total_discount_head',number_format($st_trans_head->total_discount,2)) }}" class="form-control text-right" required>
                                            @error('total_discount_head')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    <div class="form-group">
                                            <label for="total_tax_head">{{__('admin.total_tax_head')}}: </label>
                                            <input  readonly name="total_tax_head" id="total_tax_head" value="{{ old('total_tax_head',number_format($st_trans_head->total_tax,2)) }}" class="form-control text-right" required>
                                            @error('total_tax_head')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                         <div class="form-group">
                                            <label for="total_invoice_head">{{__('admin.total_invoice_head')}}: </label>
                                            <input  readonly name="total_invoice_head" id="total_invoice_head" value="{{ old('total_invoice_head',number_format($st_trans_head->total_invoice,2)) }}" class="form-control text-right" required>
                                            @error('total_invoice_head')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                         <div class="form-group">
                                            <label for="acc_transaction_head">{{__('admin.acc_transaction_heads')}}: </label>
                                            <input  readonly name="acc_transaction_head" id="acc_transaction_head" value="{{ old('acc_transaction_head') }}" class="form-control" >
                                            @error('acc_transaction_head')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>   
                                     
                              
                                  
                                      <div class="col-12">
                                        <div class="form-group">
                                            <label for="note_head">{{__('admin.note_head')}}: </label>
                                            <textarea name="note_head" class="form-control">{{ old('note_head',$st_trans_head->note) }}</textarea>
                                            @error('note_head')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>


                            <!--    <div class="form-group pt-4">-->
                            <!--        <button type="button" type="submit" class="btn btn-primary">{{__('admin.Update_StTransHead')}}</button>-->
                            <!--    </div>-->
                            <!--</form>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Row -->
<div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12 ">
                        <div class="card custom-card">
                        <div class="card-body">
                            <div>
                                <h6 class="card-name mb-1">{{__('admin.AccTransactionDetails')}}</h6>
                            </div>
                            <!-- Row -->
        					<div class="table-responsive">
        					    <!--<table id="example-input" class="table table-bordered text-nowrap">-->
        					    <table class="table table-bordered">
									<thead>
										<tr>
											<th>{{__('admin.serial')}}: </th>
											<th>{{__('admin.product')}}: </th>
											<th>{{__('admin.unit')}}: </th>
											<th>{{__('admin.quantity')}}:</th>
											<th>{{__('admin.price')}}: </th>
											<th>{{__('admin.total_value')}}: </th>
											<th>{{__('admin.discount')}}: </th>
											<th>{{__('admin.tax')}}: </th>
											<th>{{__('admin.total_invoice')}}: </th>
											<th>{{__('admin.note')}}: </th>
											@if($st_trans_head->acc_transaction_head == null)
											<th>{{__('admin.action')}}</th>
										    @endif
										</tr>
									</thead>
									<tbody id="trans-details-row">
									    @foreach($st_trans_head->st_trans_details as $key=>$st_trans_detail)
										<tr class="end-trans-div">
                        					<td><input class="form-control serial input-sm" type="text" readonly name="serial[]" value="{{ old('serial',$st_trans_detail->serial) }}" required></td>
                        						<input type="hidden" name="id[]" value="{{$st_trans_detail->id}}">
                        					<td>
                        						<select class="form-control custom-select product_id select-sm select2" name="product_id[]" required>
                        						  <option></option>
                                                    @foreach($products as $key => $product)
                                                    <option value="{{$product->id.','.$product->code }}" data-product-price="{{$product->price}}" data-retail-price="{{$product->retail_price}}" {{ old('product_id',$st_trans_detail->product_id) == $product->id ? 'selected' : null }}>{{$product->code .' - '. $product->name_ar .' - '. $product->name_en}}</option>
                                                    @endforeach
                        						</select>
                        						<button type="button" class="btn btn-info btn-sm product_filter"><i class="fas fa-filter"></i></button>
                        					</td>
                        					<td>
                        						<select class="form-control custom-select unit_id select-sm select2" name="unit_id[]" required>
                        						  <option></option>
                                                    @foreach($units as $key => $unit)
                                                    <option value="{{$unit->id}}" {{ old('unit_id',$st_trans_detail->unit_id) == $unit->id ? 'selected' : null }}>{{$unit->code .' - '. $unit->name_ar .' - '. $unit->name_en}}</option>
                                                    @endforeach
                        						</select>
                        					</td>
                        					<td><input type="number" step="1" class="form-control text-right quantity input-sm"  name="quantity[]" value="{{ old('quantity',$st_trans_detail->quantity) }}" required></td>
                        					<td><input class="form-control text-right price input-sm"   name="price[]" value="{{ old('price',number_format($st_trans_detail->price,2)) }}" required></td>
                        					<td><input class="form-control text-right total_value input-sm" readonly  name="total_value[]" value="{{ old('total_value',number_format($st_trans_detail->total_value,2)) }}" required></td>
                        					<td><input class="form-control text-right discount input-sm"  name="discount[]" value="{{ old('discount',number_format($st_trans_detail->discount,2)) }}" required></td>
                        					<td><input class="form-control text-right tax input-sm"  name="tax[]" value="{{ old('tax',number_format($st_trans_detail->tax,2)) }}" required></td>
                        					<td><input class="form-control text-right total_invoice input-sm" readonly  name="total_invoice[]" value="{{ old('total_invoice',number_format($st_trans_detail->total_invoice,2)) }}" required></td>
                        					<td><textarea class="form-control" name="note[]" rows="1"></textarea></td>
											@if($st_trans_head->acc_transaction_head == null)
											<td>
										    @if($loop->first)<button type="button" class="btn-sm btn btn-info" id="add-trans-details-div"><i class="fe fe-plus-circle"></i></button>@endif   
											<button type="button" class="btn btn-primary btn-sm update-trans-details-row"><i class="fa fa-edit"></i></button>
											<button type="button" class="btn btn-danger btn-sm delete-trans-details-row"><i class="fa fa-trash"></i></button></td>
										    @endif
										</tr>
										@endforeach
										
									</tbody>
								</table>
        					</div>
        					<!-- End Row -->
                              
                        </div>
                    </div>
                </div>
                </div>
                
        <div class="form-group pt-4">
            <button type="button" id="submit-button" class="btn btn-primary">{{__('admin.Update_StTransHead')}}</button>
        </div>

</form>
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
                    let products = response.products;
                        product_id.append(`<option></option>`);
                    $.each(products, function(index, product) {
                    var newOption = new Option(locale == 'en' ? product.name_en :product.name_ar , product.id, false, false);
                    product_id.append(newOption);
                });
                            $('#modaldemo3').modal('hide');

                    
                },
                errors:function(){
                    alert('error');

                },
            });
        });
        
        var count = $('.serial').last().val();
        $("#trans-details-row").on("change", ".product_id",function () {
            reset($(this));
        var price = $(this).find("option:selected").data("product-price");
        var price_input = $(this).closest(".end-trans-div").find(".price");
        let client_category = $("#client_id").find("option:selected").data('client-category');
        if(client_category === "Retail client"){
            // alert(client_category);
        price_input.val(retail_price);
        }else{
            // alert(client_category);
        price_input.val(price);
        }
        calculate();
       
   
});
$("#trans-details-row").on('change','.quantity,.tax,.discount ,.price',function (e) {
    e.preventDefault();
    let price = $(this).closest(".end-trans-div").find(".price");
//   if (parseFloat(price.val()) == 0.00) {
//       $(this).val(0);
//     alert("select product please");
//     return;
// }
    calculate();
   
   
});
function calculate(){
    $("#total_value_head").val(0.00);
    $("#total_tax_head").val(0.00);
    $("#total_discount_head").val(0.00);
    $("#total_invoice_head").val(0.00);
    $(".quantity").each(function(){
    let total_value = $(this).closest(".end-trans-div").find(".total_value");
    let tax = $(this).closest(".end-trans-div").find(".tax");
    let discount = $(this).closest(".end-trans-div").find(".discount");
    let total_invoice = $(this).closest(".end-trans-div").find(".total_invoice");
    let price = $(this).closest(".end-trans-div").find(".price");
   
    total_value.val(parseFloat($(this).val()) * parseFloat(price.val().replace(/,/g, '')));
    total_invoice.val(parseFloat(total_value.val()) + parseFloat(tax.val()) - parseFloat(discount.val()));
        numberFormat(total_value);
        numberFormat(tax);
        numberFormat(discount);
        numberFormat(total_invoice);
    
        var current_total_value_head = parseFloat(total_value.val().replace(/,/g, ''));
        var current_total_tax_head = parseFloat(tax.val().replace(/,/g, ''));
        var current_total_discount_head = parseFloat(discount.val().replace(/,/g, ''));
        var current_total_invoice_head = parseFloat(total_invoice.val().replace(/,/g, ''));
    
        var existing_total_value_head = parseFloat($("#total_value_head").val().replace(/,/g, ''));
        var existing_total_tax_head = parseFloat($("#total_tax_head").val().replace(/,/g, ''));
        var existing_total_discount_head = parseFloat($("#total_discount_head").val().replace(/,/g, ''));
        var existing_total_invoice_head = parseFloat($("#total_invoice_head").val().replace(/,/g, ''));
        
        $("#total_value_head").val(existing_total_value_head + current_total_value_head);
        $("#total_tax_head").val(existing_total_tax_head + current_total_tax_head);
        $("#total_discount_head").val(existing_total_discount_head + current_total_discount_head);
        $("#total_invoice_head").val(existing_total_invoice_head + current_total_invoice_head);
    
        numberFormat($("#total_value_head"));
        numberFormat($("#total_tax_head"));
        numberFormat($("#total_discount_head"));
        numberFormat($("#total_invoice_head"));
    });
}
function reset(obj){
    let total_value = obj.closest(".end-trans-div").find(".total_value");
    let tax = obj.closest(".end-trans-div").find(".tax");
    let qty = obj.closest(".end-trans-div").find(".quantity");
    let discount = obj.closest(".end-trans-div").find(".discount");
    let total_invoice = obj.closest(".end-trans-div").find(".total_invoice");
    let price = obj.closest(".end-trans-div").find(".price");
        qty.val(1);
        numberFormat(total_value.val(0.00));
        numberFormat(tax.val(0.00));
        numberFormat(discount.val(0.00));
        numberFormat(total_invoice.val(0.00));
        return;
}
 $("#submit-button").on("click",function (event) {
         event.preventDefault();
         var valid = true;
         $("form").find('input[required], select[required]').each(function () {
          var elementValue = $(this).val();
            // alert(elementValue);
          // Check if the element value is empty or the default "Select an option" value
          if (!elementValue || (this.tagName.toLowerCase() === 'select' && elementValue === '')) {
            // Display an alert if the required field is empty
            
            Swal.fire({
				title: "{{__('admin.Please fill in all required fields.')}}",
				type: "warning",
				confirmButtonClass: "btn btn-danger",});
				 valid = false;
				 $(this).addClass('border border-danger');
            return false; // Stop further processing
          }
         
               
          
        });
         if(valid){
          $("form").submit();
          }
        
             
     
     });
        
function trans_details(count){
return` <tr class="end-trans-div">
					<td><input class="form-control serial input-sm" type="text" readonly name="serial[]" value="${count}" required></td>
					   <input type="hidden" name="id[]" value="0">
					<td>
						<select class="form-control custom-select product_id select-sm select2" name="product_id[]" required>
						  <option></option>
                            @foreach($products as $key => $product)
                            <option value="{{$product->id.','.$product->code }}" data-product-price="{{$product->price}}" data-retail-price="{{$product->retail_price}}" {{ old('product_id') == $product->id ? 'selected' : null }}>{{$product->code .' - '. $product->name_ar .' - '. $product->name_en}}</option>
                            @endforeach
						</select>
					</td>
						<td>
    						<select class="form-control custom-select unit_id select-sm select2" name="unit_id[]" required>
    						  <option></option>
                                @foreach($units as $key => $unit)
                                <option value="{{$unit->id}}" {{ old('unit_id',$st_trans_detail->unit_id) == $unit->id ? 'selected' : null }}>{{$unit->code .' - '. $unit->name_ar .' - '. $unit->name_en}}</option>
                                @endforeach
    						</select>
    					</td>
					
				    
					<td><input type="number" step="1" class="form-control text-right quantity input-sm"  name="quantity[]" value="{{ old('quantity',1) }}" required></td>
					<td><input class="form-control text-right price input-sm"   name="price[]" value="{{ old('price',0.00) }}" required></td>
					<td><input class="form-control text-right total_value input-sm" readonly  name="total_value[]" value="{{ old('total_value',0.00) }}" required></td>
					<td><input class="form-control text-right discount input-sm"  name="discount[]" value="{{ old('discount',0.00) }}" required></td>
					<td><input class="form-control text-right tax input-sm"  name="tax[]" value="{{ old('tax',0.00) }}" required></td>
					<td><input class="form-control text-right total_invoice input-sm" readonly  name="total_invoice[]" value="{{ old('total_invoice',0.00) }}" required></td>
					<td><textarea class="form-control" name="note[]" rows="1"></textarea></td>
					<td><button type="button" class="btn btn-danger btn-sm delete-trans-details-div"><i class="fa fa-trash"></i></button></td>
				</tr>`;}
              $("#trans-details-row").on('click', '#add-trans-details-div', function (e) {
                 e.preventDefault();
                 count++;
                $('#trans-details-row').append(trans_details(count));
                $('select').select2();
            });
           $("#trans-details-row").on('click', '.delete-trans-details-div', function (e) {
            e.preventDefault();
            $(this).parents('.end-trans-div').remove();
             calculate();
        });
       

       
        var old_serial = $("#invoice_number").val();
        $("#invoice_number").on("change",function(){
            var serial = $(this);
            $.ajax({
                url: "{{route('admin.st_trans_head.checkInvoiceNumberHead')}}",
                type: "get",
                data: {
                    // _token: $("meta[name=csrf-token]").attr("content"),
                    serial: serial.val(),
                },
                success: function(response){
                    if(response.message == '0'){
                        serial.val(old_serial);
                         Swal.fire({
            				title: "{{__('admin.Please write unique invoice Number.')}}",
            				type: "warning",
            				confirmButtonClass: "btn btn-danger",});
                        
                    }else{
                        
                    }
                }
            });
        });
        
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
             $('#trans-details-row').append(trans_details(count));
                $('select').select2();
                 $('.form-control').eq(index + 1).focus();
            
          } else {
            // Focus on the next input field
            $('.form-control').eq(index + 1).focus();
          }
        }
      });
      $("#trans-details-row").on('click','.update-trans-details-row',function(e){
			  e.preventDefault();
			  let parentdiv=$(this).parents('.end-trans-div');
			  let serial = parentdiv.find("input[name='serial[]']");
			  let product_id = parentdiv.find("select[name='product_id[]']");
			  let quantity = parentdiv.find("input[name='quantity[]']");
			  let price = parentdiv.find("input[name='price[]']");
			  let total_value = parentdiv.find("input[name='total_value[]']");
			  let tax = parentdiv.find("input[name='tax[]']");
			  let discount = parentdiv.find("input[name='discount[]']");
			  let total_invoice = parentdiv.find("input[name='total_invoice[]']");
			  let note = parentdiv.find("input[name='note[]']");
			  let id = parentdiv.find("input[name='id[]']");
			  let total_value_head = $("#total_value_head").val();
              let total_tax_head = $("#total_tax_head").val();
			  let total_discount_head = $("#total_discount_head").val();
              let total_invoice_head = $("#total_invoice_head").val();
			   	 $.ajax({
                url: "{{route('admin.update_st_trans_details_row')}}",
                type: "put",
                data: {
                    _token: $("meta[name=csrf-token]").attr("content"),
                    serial:serial.val(),
                    product_id:product_id.val(),
                    quantity:quantity.val(),
                    price:price.val(),
                    total_value:total_value.val(),
                    tax:tax.val(),
                    discount:discount.val(),
                    total_invoice:total_invoice.val(),
                    note:note.val(),
                    id:id.val(),
                    total_value_head:total_value_head,
                    total_tax_head:total_tax_head,
                    total_discount_head:total_discount_head,
                    total_invoice_head:total_invoice_head,
                   
                },
                success: function(response){
                     toastr.success(response.message);
                     
                    
                }
            });
		
			});
      
			$("#trans-details-row").on('click','.delete-trans-details-row',function(e){
			  e.preventDefault();
			  	 let parentdiv=$(this).parents('.end-trans-div');
			  	 let id = parentdiv.find("input[name='id[]']");
			  	 let total_value_head = $("#total_value_head").val();
                 let total_tax_head = $("#total_tax_head").val();
			     let total_discount_head = $("#total_discount_head").val();
                 let total_invoice_head = $("#total_invoice_head").val();
			  Swal.fire({
		  title: '{{__('admin.Are_you_sure?')}}',
		  text: '{{__('admin.Your_will_not_be_able_to_recover_this_imaginary_file!')}}',
		  type: 'warning',
		  showCancelButton: true,
		  confirmButtonClass: 'btn btn-danger',
		  confirmButtonText: '{{__('admin.Yes,_delete_it!')}}',
          showCancelButtonText: '{{__('admin.Cancel!')}}',
		  closeOnConfirm: true
		},
		function(){
			  $.ajax({
                url: "{{route('admin.delete_st_trans_details_row')}}",
                type: "delete",
                data: {
                    _token: $("meta[name=csrf-token]").attr("content"),
                    id: id.val(),
                    total_value_head:total_value_head,
                    total_tax_head:total_tax_head,
                    total_discount_head:total_discount_head,
                    total_invoice_head:total_invoice_head,
                },
                success: function(response){
                     toastr.success(response.message);
                     parentdiv.remove();
                     calculate();
                    
                }
                    
                });
                
		});

			});
		
      function numberFormat(input, decimalPlaces = 2, thousandsSeparator = ',', decimalSeparator = '.') {
        let inputNumber = input.val();
    if (isNaN(inputNumber) || inputNumber === null) {
        return;
    }

    const fixedNumber = Number(inputNumber).toFixed(decimalPlaces);
    const parts = fixedNumber.toString().split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousandsSeparator);

    input.val(parts.join(decimalSeparator));
    return ;
    }
       let locale = "{!! session()->get('locale') !!}";
        let clients = {!! $clients->toJson() !!};
        let vendors = {!! $vendors->toJson() !!};
        let others = {!! $others->toJson() !!};
        let selected_client_id= {!! $st_trans_head->client_id !!}
        let to_client="{{__('admin.to client')}}"
        let to_vendor="{{__('admin.to vendor')}}"
        let to_other="{{__('admin.to other')}}"
        let from_client="{{__('admin.from client')}}"
        let from_vendor="{{__('admin.from vendor')}}"
        let from_other="{{__('admin.from other')}}"
        let to_store="{{__('admin.to store')}}"
        let from_store="{{__('admin.from store')}}"
        onloadmakechange();
        $("#trans_type").on("change",function(){
            if($(this).val() == "client_invoice"){
                $("#labeltextclient").text(to_client);
                $("#labeltextstore").text(from_store);
                
            }else{
                $("#labeltextclient").text(from_client);
                $("#labeltextstore").text(to_store);
            }
                    
                });
                 $("#client_type").on("change",function(){
                    onloadmakechange();
                    
                });
                function onloadmakechange(){
                    if($("#trans_type").val() == "client_invoice"){
                switch($("#client_type").val()){
                    case 'client':
                        $("#labeltextclient").text(to_client);
                        fill_client_inputs(clients);
                        break;
                    case 'vendor':
                        $("#labeltextclient").text(to_vendor);
                        fill_client_inputs(vendors);
                        break;
                    case 'other':
                        $("#labeltextclient").text(to_other);
                        fill_client_inputs(others);
                        break;
                        
                    
                }

            }else{
                 switch($("#client_type").val()){
                    case 'client':
                        $("#labeltextclient").text(from_client);
                        fill_client_inputs(clients);
                        break;
                    case 'vendor':
                        $("#labeltextclient").text(from_vendor);
                        fill_client_inputs(vendors);
                        break;
                    case 'other':
                        $("#labeltextclient").text(from_other);
                        fill_client_inputs(others);
                        break;
                        
                    
                }
            }
                }
            function fill_client_inputs(vendors){
                $('option', $("#client_id")).remove();
                $("#client_id").append($('<option></option>').val('').html(''));
                
                 $.each(vendors, function (val, vendor) {
                        let selected =  (selected_client_id == vendor.id) ? 'selected' : '';   
                     
                        $("#client_id").append($('<option '+ selected +'></option>').val(vendor.id).html(locale == 'ar' ? vendor.name_ar +' - '+vendor.code  : vendor.name_en+' - '+vendor.code).attr('client-category',vendor.client_category.name_en));
                    });
                
            }
              // Datepicker
	$('.fc-datepicker').datepicker({
		showOtherMonths: true,
		selectOtherMonths: true,
// 		 dateFormat: 'dd-mm-yy'
		 dateFormat: 'yy-mm-dd'
	});
		var invoice_due_date = {{$configuration->invoice_due_date}};
		addDaysToDate($("#date_head"),$("#due_date"),invoice_due_date);

	$("#date_head").on('change',function(){
	    addDaysToDate($(this),$("#due_date"),invoice_due_date);
	});
	$("#type_head,#trans_type").on("change",function(){
        var invoice_number = $("#invoice_number");
        $.ajax({
            url: "{{route('admin.st_trans_head.get_latest_mov_num')}}",
            type: "get",
            data: {
                // _token: $("meta[name=csrf-token]").attr("content"),
                trans_type: $("#trans_type").val(),
                type: $("#type_head").val(),
            },
            success: function(response){
                    invoice_number.val(response.latest_number);
                
            }
        });
    });
     
    });
        function addDaysToDate(date_head,due_date,days) {
    // Get the current date value from the input
    let currentDate = new Date(date_head.val());
    
    // Add 15 days to the current date
    currentDate.setDate(currentDate.getDate() + days);
    
    // Format the date back to 'YYYY-MM-DD' for the input field
    let year = currentDate.getFullYear();
    let month = String(currentDate.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed
    let day = String(currentDate.getDate()).padStart(2, '0');
    
    // Set the updated date back into the input field
    due_date.val(`${year}-${month}-${day}`);
}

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
