@extends('admin::layouts.admin')
@section('content')
@section('style')
<!---DataTables css-->
<link href="{{asset('public/backend/assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{asset('public/backend/assets/plugins/datatable/responsivebootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{asset('public/backend/assets/plugins/datatable/fileexport/buttons.bootstrap4.min.css')}}" rel="stylesheet" />
<style>
  .select2 {
            width: 100% !important;
        }
</style>
@endsection
<!-- Page Header -->
<!--<div class="page-header">-->
<!--    <div>-->

<!--    </div>-->
<!--  {{--  <div class="btn btn-list">-->
<!--      @can('update_acc_transaction_head')-->
<!--        <a class="btn ripple btn-info" href="#" id ="publishOrUnpublish"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</a>-->
<!--        @endcan-->
<!--    @can('delete_acc_transaction_head')-->
<!--        <a class="btn ripple btn-danger" href="#" id ="deleteallselected"><i class="fe fe-trash"></i>{{__('admin.Delete_All')}}</a>-->
<!--        @endcan-->
<!--    @can('add_acc_transaction_head')-->
<!--        <a class="btn ripple btn-primary" href="{{route('admin.acc_transaction_heads.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.Add_AccTransactionHead')}}</a>-->
<!--    @endcan-->

<!--    </div>--}}-->
<!--</div>-->
<!-- End Page Header -->
<!-- Row -->
<div class="row">
    <div class="col-lg-12">
        <div class="card custom-card overflow-hidden">
            <div class="card-body">
                
                <div>
                    <h6 class="card-title mb-1">{{__('admin.product_movement_statments')}}</h6>

                </div>
              
                <form action="{{ route('admin.product.product_movement_statments') }}" method="get">
                <div class="row">
                    {{--
                     <div class="col-3">
                        <label for="company_id">{{__('admin.company_id')}}: <span class="tx-danger"></span></label>
                        <select name="company_id" id="company_id" class="form-control select2">
                            @foreach($companies as $company)
                            <option value="{{$company->id}}" {{old('company_id', request()->input('company_id')) == ($company->id) ? 'selected' : ''}}>{{$company->id .' - '. $company->name_ar .' - '. $company->name_en}}</option>
                            @endforeach
                        </select>
                        @error('company_id')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                     <div class="col-3">
                        <label for="branch_id">{{__('admin.branch_id')}}: <span class="tx-danger"></span></label>
                        <select name="branch_id" id="branch_id" class="form-control select2">
                            @foreach($branches as $branch)
                            <option value="{{$branch->id}}" {{old('branch_id', request()->input('branch_id')) == ($branch->id) ? 'selected' : ''}}>{{$branch->id .' - '. $branch->name_ar .' - '. $branch->name_en}}</option>
                            @endforeach
                        </select>
                        @error('branch_id')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    --}}
                    <div class="col-lg-3">
                        <div class="mg-b-20">
                            <label for="date_from">{{__('admin.date_from')}}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fe fe-calendar lh--9 op-6"></i>
                                    </div>
                                </div>
                                <input  id="date_from" name="date_from" value="{{ old('date_from', request()->input('date_from'))}}" class="form-control fc-datepicker " placeholder="MM/DD/YYYY" type="text" >
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mg-b-20">
                            <label for="date_to">{{__('admin.date_to')}}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fe fe-calendar lh--9 op-6"></i>
                                    </div>
                                </div>
                                
                                <input id="date_to" name="date_to" value="{{ old('date_to', request()->input('date_to'))}}" class="form-control fc-datepicker " placeholder="MM/DD/YYYY" type="text" >
                            </div>
                        </div>
                    </div>
                     <div class="col-3" id="check0">
                                    <label for="store_id">{{__('admin.store_id')}}: <span class="tx-danger"></span></label>
                                    <select id="store_id" name="store_id" class="form-control select2 store_id"  required>
                                        <option></option>
                                         @foreach($stores as $store)
                                <option value="{{$store->id}}" {{old('store_id', request()->input('store_id')) == $store->id ? 'selected' : ''}}>
                                    {{$store->name_ar }}
                                </option>
                                @endforeach
                                       
                                    </select>
                                    @error('store_id')<span class="text-danger">{{ $message }}</span>@enderror

                    </div>
                     <div class="col-3">
                        <label for="order_by">{{__('admin.order_by')}}: <span class="tx-danger"></span></label>
                        <select id="order_by" name="order_by" class="form-control select2 order_by">
                            <option value="date" {{old('order_by', request()->input('order_by')) == 'date' ? 'selected' : ''}}>{{__('admin.date')}}</option>
                            <option value="product" {{old('order_by', request()->input('order_by')) == 'product' ? 'selected' : ''}}>{{__('admin.product')}}</option>
                        </select>
                        @error('order_by')<span class="text-danger">{{ $message }}</span>@enderror

                    </div>
                   
                    
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="brand">{{ __('admin.brand') }}: </label>
                                <select name="brand" id="brand" class="form-control select2">
                                    <option></option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ $brand->id == request()->input('brand') ? 'selected' : '' }}>
                                            {{ session()->get('locale') == 'en' ? $brand->name_en : $brand->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="product_category">{{ __('admin.product_category') }}: </label>
                                <select name="product_category" id="product_category" class="form-control select2">
                                    <option></option>
                                     @foreach ($product_categories as $product_category)
                                        <option value="{{ $product_category->id }}" {{ $product_category->id == request()->input('product_category') ? 'selected' : '' }}>
                                            {{ session()->get('locale') == 'en' ? $product_category->name_en : $product_category->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="product_sub_category">{{ __('admin.product_sub_category') }}: </label>
                                <select name="product_sub_category" id="product_sub_category"
                                    class="form-control select2">
                                    <option></option>
                                     @foreach ($product_sub_categories as $product_sub_category)
                                        <option value="{{ $product_sub_category->id }}" {{ $product_sub_category->id == request()->input('product_sub_category') ? 'selected' : '' }}>
                                            {{ session()->get('locale') == 'en' ? $product_sub_category->name_en : $product_sub_category->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                      <div class="col-4">
                        <label for="product_from">{{__('admin.product')}}: <span class="tx-danger"></span></label>
                        <div class="d-flex align-items-center">
                            <select name="product_from" id="product_id" class="form-control select2" >
                                <option></option>
                                @foreach($products as $product)
                                <option value="{{$product->id}}" {{old('product_from', request()->input('product_from')) == $product->id ? 'selected' : ''}}>
                                    {{$product->code .' - '. $product->name_ar }}
                                </option>
                                @endforeach
                            </select>
                            <!--<button type="button" class="btn btn-info btn-sm ml-2 product_filter">-->
                            <!--    <i class="fas fa-filter"></i>-->
                            <!--</button>-->
                        </div>
                        @error('product_from')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>

                    <!-- <div class="col-6">-->
                    <!--    <label for="chose">{{__('admin.chose')}}: <span class="tx-danger"></span></label>-->
                    <!--    <select name="chose" id="chose" class="form-control select2" required>-->
                    <!--        <option></option>-->
                    <!--        <option value="1" {{old('chose', request()->input('chose')) == '1' ? 'selected' : ''}}>{{__('admin.chose from to store')}}</option>-->
                    <!--        <option value="0" {{old('chose', request()->input('chose')) == '0' ? 'selected' : ''}}>{{__('admin.chose multiple store')}}</option>-->
                    <!--    </select>-->
                    <!--    @error('chose')<span class="text-danger">{{ $message }}</span>@enderror-->
                    <!--</div>-->
                    <!-- <div class="col-10 d-none" id="check1">-->
                    <!--     <div class="row">-->
                    <!--             <div class="col-5">-->
                    <!--                <label for="store_from">{{__('admin.store_from')}}: <span class="tx-danger"></span></label>-->
                    <!--                <select name="store_from" id="" class="form-control select2 store_id" >-->
                    <!--                    <option></option>-->
                                       
                    <!--                </select>-->
                    <!--                @error('store_from')<span class="text-danger">{{ $message }}</span>@enderror-->
                    <!--            </div>-->
                    <!--             <div class="col-5">-->
                    <!--                <label for="store_to">{{__('admin.store_to')}}: <span class="tx-danger"></span></label>-->
                    <!--                <select name="store_to" id="" class="form-control select2 store_id" >-->
                    <!--                    <option></option>-->
                                       
                    <!--                </select>-->
                    <!--                @error('store_to')<span class="text-danger">{{ $message }}</span>@enderror-->
                    <!--            </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    
                    
                    
                    {{-- <div class="col-6">
                        <label for="product_to">{{__('admin.product')}}: <span class="tx-danger"></span></label>
                        <select name="product_to" id="product_to" class="form-control select2">
                            <option></option>
                            @foreach($products as $product)
                            <option value="{{$product->id}}" {{old('product_to', request()->input('product_to')) == $product->id ? 'selected' : ''}}>{{$product->id .' - '. $product->name_ar .' - '. $product->name_en}}</option>
                            @endforeach
                        </select>
                        @error('product_to')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                     --}}
                     

                    <div class="col-2">
                        <div class="form-group">
                            <br>
                            <button type="submit" name="submit" class="btn ripple btn-info">{{__('admin.Search')}}</button>
                        </div>
                    </div>
                </div>
                </form>


                <div class="table-responsive">
                    <table id="statmentsexportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                        <thead>
                            <tr>
                                <th>{{__('admin.date')}} </th>
                                <th>{{__('admin.code')}} </th>
                                <th>{{__('admin.name')}} </th>
                                <th>{{__('admin.number')}} </th>
                                <th>{{__('admin.type')}} </th>
                                <th>{{__('admin.to_type')}} </th>
                                 <th>{{__('admin.fromorto')}} </th>
                                <th>{{__('admin.fromorto')}} </th>
                                <th>{{__('admin.debit_amount')}} </th>
                                <th>{{__('admin.credit_amount')}} </th>
                                <th>{{__('admin.diff_amount')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{__('admin.the rest')}}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class="text-right">{{$start_balance}}</td>
                                
                            </tr> 
                            
                            @php  $sum_debit=0;$sum_credit=0;$sum_diff=0;$diff=0; @endphp
                            
                            @foreach($receive_item_details as $receive_item_detail)
                           
                            @php
                           
                              if(in_array($receive_item_detail->store_id,$request_store_ids)){
                                    if($receive_item_detail->trans_type == "receive_item" || $receive_item_detail->trans_type == "return_invoice"){
                                     $diff = $start_balance + $receive_item_detail->quantity;
                                      $sum_debit +=$receive_item_detail->quantity;
                                      
                                     }elseif($receive_item_detail->trans_type =="return_item" || $receive_item_detail->trans_type =="invoice"){
                                     $diff = $start_balance - $receive_item_detail->quantity;
                                      $sum_credit +=$receive_item_detail->quantity;
                                      
                                     }
                                    
                                }else{
                                    
                                    if($receive_item_detail->trans_type == "return_item" || $receive_item_detail->trans_type == "invoice"){
                                     $diff = $start_balance + $receive_item_detail->quantity;
                                      $sum_debit +=$receive_item_detail->quantity;
                                      
                                     }elseif($receive_item_detail->trans_type =="receive_item" || $receive_item_detail->trans_type =="return_invoice"){
                                     $diff = $start_balance - $receive_item_detail->quantity;
                                      $sum_credit +=$receive_item_detail->quantity;
                                      
                                     }
                                    
                                }
                           
                            
                           
                           
                            $sum_diff +=$diff;
                            $start_balance =$diff;
                            
                            @endphp
                             <tr>
                                <td >{{$receive_item_detail->date }}</td>
                                <td >{{$receive_item_detail->product_code}}</td>
                                <td >{{$receive_item_detail->product_name_ar}}</td>
                                <td >{{$receive_item_detail->number}}</td>
                                <td >{{__('admin.'.$receive_item_detail->trans_type)}}</td>
                                <td >{{__('admin.'.$receive_item_detail->client_type)}}</td>
                                @if($receive_item_detail->trans_type=="receive_item")
                                <td class="">{{session()->get("locale") == 'en' ? __('admin.from').': '.$receive_item_detail->client->name_en ?? '' : __('admin.from').': '.$receive_item_detail->client->name_ar ?? '' }}</td>
                                <td class="">{{session()->get("locale") == 'en' ? __('admin.to').': '.$receive_item_detail->store->name_en : __('admin.to').': '.$receive_item_detail->store->name_ar }}</td>
                                @else
                                <td class="">{{session()->get("locale") == 'en' ? __('admin.to').': '.$receive_item_detail?->client?->name_en ?? '' : __('admin.to').': '.$receive_item_detail?->client?->name_ar ?? '' }}</td>
                                <td class="">{{session()->get("locale") == 'en' ? __('admin.from').': '.$receive_item_detail->store->name_en : __('admin.from').': '.$receive_item_detail->store->name_ar }}</td>
                                @endif
                               @if(in_array($receive_item_detail->store_id,$request_store_ids))
                                     @if($receive_item_detail->trans_type == "receive_item" || $receive_item_detail->trans_type == "return_invoice" )
                                    <td class="text-right">{{$receive_item_detail->quantity}}</td>
                                    <td class="text-right">-</td>
                                    @else
                                    <td class="text-right">-</td>
                                    <td class="text-right">{{$receive_item_detail->quantity}}</td>
                                    @endif
                               @else
                                     @if($receive_item_detail->trans_type == "return_item" || $receive_item_detail->trans_type == "invoice")
                                    <td class="text-right">{{$receive_item_detail->quantity}}</td>
                                    <td class="text-right">-</td>
                                    @else
                                    <td class="text-right">-</td>
                                    <td class="text-right">{{$receive_item_detail->quantity}}</td>
                                    @endif
                               @endif
                                <td class="text-right">{{$diff}}</td>

                              
                            @endforeach
                            <tr>
                                <td>{{__('admin.total')}}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class="text-right">{{$sum_debit}}</td>
                                <td class="text-right">{{$sum_credit}}</td>
                                <td class="text-right">{{$diff}}</td>
                                
                            </tr>     
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Row -->

@endsection

@section('script')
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
<script>
   $(function () {
    // Initialize Datepicker
    $('.fc-datepicker').datepicker({
        showOtherMonths: true,
        selectOtherMonths: true,
        dateFormat: 'dd-mm-yy' // Change to 'yy-mm-dd' if needed
    });

@include('partial.backend.product_filter_script')

    // Function to populate stores based on the selected product
    function populateStores() {
        let productIdVal = $('#product_id').val() !== null ? $('#product_id').val() : 0;

        $.get("{{url('admin/store/get_product_stores')}}", { product_id: productIdVal }, function (data) {
            // Clear previous options
            $('.store_id').empty().append($('<option></option>').val('').html(''));

            // Append new options
            $.each(data, function (val, text) {
                let selectedVal = mergedArray.includes(parseInt(text.id)) ? "selected" : "";
                $(".store_id").append($('<option></option>')
                    .val(parseInt(text.id))
                    .html(text.name_ar)
                    .attr("selected", selectedVal === "selected")
                );
            });

            // Trigger Select2 update
            $(".store_id").select2().trigger('change');
        }, "json");
    }

    // Function to handle visibility of checkboxes based on selection
    function getChose() {
        if ($("#chose").val() == 1) {
            $("#check1").removeClass("d-none");
            $("#check0").addClass("d-none");
        } else {
            $("#check1").addClass("d-none");
            $("#check0").removeClass("d-none");
        }

        // Initialize Select2 for the checkboxes
        $('.select2').select2();
        // populateStores(); // Populate stores based on the choice
    }
    

    // Prepare selected store IDs from the request input
    var selected_store_id = {!! json_encode(request()->input('store_id')) !!} || [];
    var selected_store_from = {!! json_encode(request()->input('store_from')) !!};
    var selected_store_to = {!! json_encode(request()->input('store_to')) !!};

    // Merge all selected values into one array
    var mergedArray = Array.isArray(selected_store_id) ? selected_store_id : [selected_store_id];
    mergedArray.push(selected_store_from, selected_store_to);
    mergedArray = mergedArray.map(value => parseInt(value, 10)).filter(value => !isNaN(value) && value !== null);

    console.log(mergedArray); // Log the merged array for debugging

    // Initial population of stores
    // populateStores();
    // getChose();

    // Event handler for product selection change
    $("#product_id").change(function () {
        // populateStores();
        return false;
    });
     $("#chose").change(function () {
	    getChose();
        mergedArray=[];
	 });
	     var head = "{{__('admin.product_movement_statments')}}"; // Get the selected option's text
        var selected_product_name = $("#product_id option:selected").text(); // Get the selected option's text
        var selected_store_name = $("#store_id option:selected").text(); // Get the selected option's text
        var parts = selected_product_name.split('-'); // Split the text by the hyphen
        var selected_product_name = ''; // Initialize the resulting string
        for (let i = 0; i < parts.length - 1; i++) {
            selected_product_name += `${parts[i].trim()} - `;
        }
        selected_product_name += `${parts[parts.length -1].trim()} `;
        
	       $('#statmentsexportexample').DataTable( {
            dom: 'Bfrtip',
            ordering: false,
            columnDefs: [{'code':'string'}],
		    lengthChange: false,
		    pageLength: 100, 
            buttons: [
                {
                    extend: 'print',
                    text: 'print',
                    title: '',
                    header: true,
                    footer: true,
                    autoPrint: true,
                    exportOptions: {
                        columns: ':visible' // Only print visible columns
                    },
                    customize: function ( win ) {
                        $(win.document.body)
                             .css({
                                    'font-size': '10pt',
                                })
                            .prepend(
                                '<img src="{{asset('uploads/configurations/source/'.$configuration->logo2)}}" width="100px" hight="100px"  style="position:absolute; top:0; left:0;" />'
                            )
                            .prepend(`<div>
                             <h5><b>${head}</b><h5/>
                             <h5>{{__('admin.product')}} : ${selected_product_name}<h5/>
                            <h5>{{__('admin.store')}} : ${selected_store_name}<h5/>
                            <h5>{{__('admin.date_from')}} : {{request()->input('date_from')}}<h5/>
                            <h5>{{__('admin.date_to')}} : {{request()->input('date_to')}}<h5/>
                            </div>`);
                        

                        $(win.document.body).find( 'table' )
                            .addClass( 'compact' )
                            .css( 'font-size', 'inherit' );
                             setTimeout(() => {
                                win.print();
                            }, 1000);
                    }
                },{
                        extend: 'excel',
                        text: 'Excel',
                        filename: `${head} ' ' ${selected_product_name}`, // Specify the file name
                        title: `${selected_product_name}`,   // Title of the table in the Excel file
                        },
                ,'colvis'
            ]
    });

});

</script>


@endsection
