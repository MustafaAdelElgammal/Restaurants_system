@extends('layouts.dashboard')
@section('content')
@section('style')
<!---DataTables css-->
<link href="{{asset('public/backend/assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{asset('public/backend/assets/plugins/datatable/responsivebootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{asset('public/backend/assets/plugins/datatable/fileexport/buttons.bootstrap4.min.css')}}" rel="stylesheet" />



@endsection
<!-- Page Header -->
<!--<div class="page-header">-->
<!--    <div>-->

<!--    </div>-->
<!--</div>-->
<!-- End Page Header -->
<!-- Row -->
<div class="row">
    <div class="col-lg-12">
        <div class="card custom-card overflow-hidden">
            <div class="card-body">
                
                <div>
                    <h6 class="card-title mb-1">{{__('admin.product_budget_report')}}</h6>

                </div>
              
                <form action="{{ route('admin.receive_prod_trans_heads.product_budget_report') }}" method="get">
                <div class="row">
                     <div class="col-3">
                        <label for="store_id">{{__('admin.store')}}: <span class="tx-danger"></span></label>
                        <select name="store_id[]" id="store_id" multiple class="form-control select2">
                            <option></option>
                            @foreach($stores as $store)
                            <option value="{{$store->id}}" {{(request()->input('store_id') != null && in_array($store->id, request()->input('store_id'))) ? 'selected' : ''}}>{{$store->id .' - '. $store->name_ar .' - '. $store->name_en}}</option>
                            @endforeach
                        </select>
                        @error('company_id')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                     <div class="col-3">
                        <label for="product_id_head">{{__('admin.product_id_head')}}: <span class="tx-danger"></span></label>
                        <select name="product_id_head" id="product_id_head" required class="form-control select2">
                            <option></option>
                            @foreach($products_head as $product)
                            <option value="{{$product->id}}" {{old('product_id_head', request()->input('product_id_head')) == ($product->id) ? 'selected' : ''}}>{{$product->name_ar .' - '. $product->name_en}}</option>
                            @endforeach
                        </select>
                        @error('branch_id')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    <div class="col-lg-3">
                        <div class="mg-b-20">
                            <label for="required_produced">{{__('admin.required_produced')}}</label>
                            <div class="input-group">
                                <input  id="required_produced" name="required_produced" required value="{{ old('required_produced', request()->input('required_produced'))}}" class="form-control" type="text" >
                            </div>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <br>
                            <button type="submit" name="submit" class="btn ripple btn-info">{{__('admin.Search')}}</button>
                        </div>
                    </div>
                </div>
                </form>
                        <div class="table-responsive">
                            <!--<table id="example-input" class="table table-bordered text-nowrap">-->
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>{{ __('admin.code') }}: </th>
                                        <th>{{ __('admin.product') }}: </th>
                                        <th>{{ __('admin.unit') }}: </th>
                                        <th>{{ __('admin.quantity_required') }}:</th>
                                        <th>{{ __('admin.actual_quantity') }}:</th>
                                        <th>{{ __('admin.deviation') }}:</th>
                                    </tr>
                                </thead>
                                <tbody id="trans-details-row">
                                    @foreach($ProdTransDetail as $PD)
                                        <tr class="end-trans-div">
                                            <td>{{ $PD->product->code }}</td>
                                            <td>{{ $PD->product->name_ar }}</td>
                                            <td>{{ $PD->unit->name_ar }}</td>
                                            <td>{{ $required_produced * $PD->quantity }}</td>
                                            <td>{{ $PD->storeQuantity }}</td>
                                            @if(($PD->storeQuantity - ($required_produced * $PD->quantity)) > 0)
                                                <td> {{ $PD->storeQuantity - ($required_produced * $PD->quantity) }}</td>
                                            @else
                                                <td style="color:red"> {{ $PD->storeQuantity - ($required_produced * $PD->quantity) }}</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>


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
                    .html(text.name_ar + ' - ' + text.name_en)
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
        populateStores(); // Populate stores based on the choice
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
    populateStores();
    getChose();

    // Event handler for product selection change
    $("#product_id").change(function () {
        populateStores();
        return false;
    });
     $("#chose").change(function () {
	    getChose();
        mergedArray=[];
	 });
});

</script>


@endsection
