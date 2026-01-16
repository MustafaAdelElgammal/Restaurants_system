@extends('layouts.dashboard')
@section('style')
    <!---DataTables css-->
    <link href="{{ asset('public/backend/assets/plugins/datatable/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/backend/assets/plugins/datatable/responsivebootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/backend/assets/plugins/datatable/fileexport/buttons.bootstrap4.min.css') }}"
        rel="stylesheet" />
    <style>
        .select2 {
            width: 100% !important;
        }
    </style>
@endsection
@section('content')
    <!-- Page Header -->
    <!--<div class="page-header">-->
    <!--    <div>-->
            <!--<h2 class="main-content-title tx-24 mg-b-5">Welcome To Dashboard</h2>-->
            <!--<ol class="breadcrumb">-->
            <!--	<li class="breadcrumb-item"><a href="{{ route('admin.home') }}">{{ __('admin.home') }}</a></li>-->
            <!--	<li class="breadcrumb-item active" aria-current="page">{{ __('admin.' . request()->segment(2)) }}</li>-->
            <!--</ol>-->
    <!--    </div>-->

    <!--</div>-->
    <!-- End Page Header -->
    <!-- Row -->
    <form action="{{ route('admin.recipe_heads.store') }}" method="post" class="needs-validation"
        enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="card custom-card">
                    <div class="card-body">
                        <div>
                            <h6 class="card-name mb-1">{{ __('admin.RecipeHead') }}</h6>
                        </div>
                        <div class="row">
                            <div class="col-md-12 col-lg-12 col-xl-12">
                                <div class="card custom-card">
                                    <div class="card-body">
                                        <div class="row top-select">
                                            <div class="col-3">
                                                <div class="form-group">
                                                    <p class="mg-b-10">{{ __('admin.Company') }}: </p>
                                                    <select name="company_id_head" class="form-control company_id select2">

                                                        @foreach ($companies as $key => $company)
                                                            <option value="{{ $company->id }}"
                                                                {{ old('company_id') == $company->id ? 'selected' : null }}>
                                                                {{ session()->get('locale') == 'ar' ? $company->name_ar : $company->name_en }}
                                                            </option>
                                                        @endforeach

                                                    </select>
                                                    @error('company_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div class="form-group">
                                                    <p class="mg-b-10">{{ __('admin.branch') }}: </p>
                                                    <select name="branch_id_head" class="form-control select2 branch_id">

                                                        @foreach ($branches as $key => $branch)
                                                            <option value="{{ $branch->id }}"
                                                                {{ old('branch_id') == $branch->id ? 'selected' : null }}>
                                                                {{ session()->get('locale') == 'ar' ? $branch->name_ar : $branch->name_en }}
                                                            </option>
                                                        @endforeach

                                                    </select>
                                                    @error('branch_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div class="mg-b-20">
                                                    <label for="date_to">{{ __('admin.date_to') }}</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text">
                                                                <i class="fe fe-calendar lh--9 op-6"></i>
                                                            </div>
                                                        </div>

                                                        <input name="date_head" id="date_head"
                                                            value="{{ old('date_head', date('Y-m-d')) }}"
                                                            class="form-control fc-datepicker " placeholder="MM/DD/YYYY"
                                                            type="text" required>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-3">
                                                <div class="form-group">
                                                    <label for="invoice_number">{{ __('admin.invoice_number') }}: </label>
                                                    <input type="text" name="invoice_number" id="invoice_number"
                                                        value="{{ old('invoice_number', $latest_number) }}"
                                                        class="form-control" required>
                                                    @error('invoice_number')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="product_id_head">{{ __('admin.product_id_head') }}:
                                                    </label>
                                                    <!--<p class="mg-b-10">{{ __('admin.product_id_head') }}: </p>-->
                                                    <select name="product_id_head" id="product_id_head"
                                                        class="form-control select2">
                                                        <option></option>
                                                        @foreach ($products_head as $key => $product)
                                                            <option value="{{ $product->id }}"
                                                                data-product-unit="{{ $product->unit_id }}"
                                                                {{ old('product_id_head') == $product->id ? 'selected' : null }}>
                                                                {{ session()->get('locale') == 'ar' ? $product->name_ar : $product->name_en }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('product_id_head')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="unit_id_head">{{ __('admin.unit_id_head') }}: </label>
                                                    <select name="unit_id_head" id="unit_id_head"
                                                        class="form-control select2">
                                                        <option></option>
                                                        @foreach ($units as $key => $unit)
                                                            <option value="{{ $unit->id }}"
                                                                {{ old('unit_id') == $unit->id ? 'selected' : null }}>
                                                                {{  $unit->name_ar . ' - ' . $unit->name_en }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('unit_id_head')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group">
                                                    <label
                                                        for="exceeding_percentage_type">{{ __('admin.exceeding_percentage_type') }}:
                                                    </label>
                                                    <select name="exceeding_percentage_type" id="exceeding_percentage_type"
                                                        class="form-control select2">
                                                        <option></option>
                                                        <option value="value"
                                                            {{ old('exceeding_percentage_type') == 'value' ? 'selected' : '' }}>
                                                            {{ __('admin.value') }}</option>
                                                        <option value="percentage"
                                                            {{ old('exceeding_percentage_type') == 'percentage' ? 'selected' : '' }}>
                                                            {{ __('admin.percentage') }}</option>
                                                    </select>
                                                    @error('exceeding_percentage_type')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group">
                                                    <label
                                                        for="exceeding_percentage">{{ __('admin.exceeding_percentage') }}:
                                                    </label>
                                                    <input type="text" name="exceeding_percentage"
                                                        id="exceeding_percentage" value="{{ old('exceeding_percentage') }}"
                                                        class="form-control" required>
                                                    @error('exceeding_percentage')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group">
                                                    <label for="minimum_production">{{ __('admin.minimum_production') }}:
                                                    </label>
                                                    <input type="text" name="minimum_production"
                                                        id="minimum_production" value="{{ old('minimum_production') }}"
                                                        class="form-control" required>
                                                    @error('minimum_production')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>





                                            <!--    <div class="col-4">-->
                                            <!--     <div class="form-group">-->
                                            <!--    <p class="mg-b-10">{{ __('admin.Status') }}: </p>-->
                                            <!--    <select name="status_head" class="form-control select2">-->
                                            <!--        <option value="1" {{ old('status') }} selected>{{ __('admin.Active') }}</option>-->
                                            <!--        <option value="0" {{ old('status') }}>{{ __('admin.Inactive') }}</option>-->
                                            <!--    </select>-->
                                            <!--    @error('status')
        <span class="text-danger">{{ $message }}</span>
    @enderror-->
                                            <!--</div>-->
                                            <!--</div>-->


                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="note_head">{{ __('admin.note_head') }}: </label>
                                                    <textarea name="note_head" value="{{ old('note_head') }}" class="form-control"></textarea>
                                                    @error('note_head')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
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
                            <h6 class="card-name mb-1">{{ __('admin.StTransDetails') }}</h6>
                        </div>
                        <!-- Row -->
                        <div class="table-responsive">
                            <!--<table id="example-input" class="table table-bordered text-nowrap">-->
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>{{ __('admin.type') }}: </th>
                                        <th>{{ __('admin.code') }}: </th>
                                        <th>{{ __('admin.name') }}: </th>
                                        <th>{{ __('admin.unit') }}: </th>
                                        <th>{{ __('admin.quantity') }}:</th>
                                        <th>{{ __('admin.note') }}: </th>
                                        <th>{{ __('admin.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="trans-details-row">
                                    <tr class="end-trans-div">
                                        <td>
                                            <select class="form-control custom-select product_type select-sm select2"
                                                name="product_type[]" required>
                                                <option></option>
                                                <option value="intermediate_product">
                                                    {{ __('admin.intermediate_product') }}</option>
                                                <option value="material">{{ __('admin.material') }}</option>
                                            </select>
                                        </td>
                                        <td>

                                            <select class="form-control custom-select product_id select-sm select2"
                                                name="product_id[]" required>
                                                <option></option>
                                                @foreach ($products as $key => $product)
                                                    <option value="{{ $product->id . ',' . $product->code }}"
                                                        data-product-unit="{{ $product->unit_id }}"
                                                        data-product-code="{{ $product->code }}"
                                                        data-product-name="{{ $product->name_en }}"
                                                        {{ old('product_id') == $product->id ? 'selected' : null }}>
                                                        {{$product->code .' - '. $product->name_ar .' - '. $product->name_en}}</option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn btn-info btn-sm product_filter"><i
                                                    class="fas fa-filter"></i></button>
                                        </td>
                                        <td><input class="form-control name input-sm" type="text" name="name[]"
                                                value="{{ old('name') }}" required></td>

                                        <td>
                                            <select class="form-control custom-select unit_id select-sm select2"
                                                name="unit_id[]" required>
                                                @foreach ($units as $key => $unit)
                                                    <option></option>
                                                    <option value="{{ $unit->id }}"
                                                        {{ old('unit_id') == $unit->id ? 'selected' : null }}>
                                                        {{  $unit->name_ar . ' - ' . $unit->name_en }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input type="text" step="1" min="1"
                                                class="form-control text-right quantity input-sm" name="quantity[]"
                                                value="{{ old('quantity', 1) }}" required></td>
                                        <td>
                                            <textarea class="form-control" name="note[]" rows="1"></textarea>
                                        </td>
                                        <td><button type="button" class="btn btn-info btn-sm"
                                                id="add-trans-details-div"><i class="fe fe-plus-circle"></i></button></td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                        <!-- End Row -->

                    </div>
                </div>
            </div>
        </div>
        <div class="form-group pt-4">
            <button type="button" id="submit-button" type="button"
                class="btn btn-primary">{{ __('admin.Add') }}</button>
        </div>
    </form>
    <!-- End Row -->

    <!-- Large Modal -->
    <div class="modal" id="modaldemo3">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">{{ __('admin.product_filter') }}</h6><button aria-label="Close"
                        class="close" data-dismiss="modal" type="button"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 col-lg-4 col-xl-4">
                            <div class="form-group">
                                <label for="brand">{{ __('admin.brand') }}: </label>
                                <select name="brand" id="brand" class="form-control select2">
                                    <option></option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}">
                                            {{ session()->get('locale') == 'en' ? $brand->name_en : $brand->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-4 col-xl-4">
                            <div class="form-group">
                                <label for="product_category">{{ __('admin.product_category') }}: </label>
                                <select name="product_category" id="product_category" class="form-control select2">
                                    <option></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-4 col-xl-4">
                            <div class="form-group">
                                <label for="product_sub_category">{{ __('admin.product_sub_category') }}: </label>
                                <select name="product_sub_category" id="product_sub_category"
                                    class="form-control select2">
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
        var product_filter = null;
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
                    url: '{{ route('admin.ReceiveItem.getProductCategory') }}',
                    type: 'POST',
                    data: {
                        brand_id: $("#brand").val(),
                    },
                    success: function(response) {
                        $('#product_category').empty();
                        let product_categories = response.product_categories;
                        $('#product_category').append(`<option></option>`);
                        $.each(product_categories, function(index, product_category) {
                            var newOption = new Option(product_category.name,
                                product_category.id, false, false);
                            $('#product_category').append(newOption);
                        });

                    },
                    errors: function() {
                        alert('error');

                    },


                });
            });
            $("#modaldemo3").on("change", "#product_category", function(e) {
                $.ajax({
                    url: '{{ route('admin.ReceiveItem.getProductSubCategory') }}',
                    type: 'POST',
                    data: {
                        brand_id: $("#brand").val(),
                        product_category_id: $("#product_category").val(),
                    },
                    success: function(response) {
                        $('#product_sub_category').empty();
                        let product_sub_categories = response.product_sub_categories;
                        $('#product_sub_category').append(`<option></option>`);
                        $.each(product_sub_categories, function(index, product_sub_category) {
                            var newOption = new Option(product_sub_category.name,
                                product_sub_category.id, false, false);
                            $('#product_sub_category').append(newOption);
                        });

                    },
                    errors: function() {
                        alert('error');

                    },
                });
            });
            $("#modaldemo3").on("change", "#product_sub_category", function(e) {
                $.ajax({
                    url: '{{ route('admin.ReceiveItem.getProduct') }}',
                    type: 'POST',
                    data: {
                        brand_id: $("#brand").val(),
                        product_category_id: $("#product_category").val(),
                        product_sub_category_id: $("#product_sub_category").val(),
                    },
                    success: function(response) {
                        let product_id = product_filter.siblings('.product_id');
                        product_id.empty();
                        let products = response.products;
                        product_id.append(`<option></option>`);
                        $.each(products, function(index, product) {
                            var newOption = new Option(product.code+'-'+product.name_ar+'-'+product.name_en, product.id, false,
                                false);
                            newOption.setAttribute('data-product-name', product
                            .name_en); // Add data-name attribute
                            newOption.setAttribute('data-product-code', product
                            .code); // Add data-code attribute
                            newOption.setAttribute('data-product-unit', product
                            .unit_id); // Add data-unit attribute
                            product_id.append(newOption); // Append the option
                            product_id.select2({}); // Reinitialize Select2
                        });
                        $('#modaldemo3').modal('hide');


                    },
                    errors: function() {
                        alert('error');

                    },
                });
            });


            var count = 1;
            $("#trans-details-row").on("change", ".product_id", function() {
                var code = $(this).find("option:selected").data("product-code");
                var name = $(this).find("option:selected").data("product-name");
                var unit_id = $(this).find("option:selected").data("product-unit");
                var name_input = $(this).closest(".end-trans-div").find(".name");
                var unit_input = $(this).closest(".end-trans-div").find(".unit_id");
                name_input.val(name);
                unit_input.val(unit_id).trigger('change');
                // alert(code);


            });
            $("#product_id_head").on("change", function() {
                var unit_id = $(this).find("option:selected").data("product-unit");
                var unit_input = $("#unit_id_head");
                unit_input.val(unit_id).trigger('change');
                // alert(code);


            });
            $("#trans-details-row").on("change", ".product_type", function() {
                var type = $(this).val();
                var product_select = $(this).closest(".end-trans-div").find(".product_id");

                $.ajax({
                    url: '{{ route('admin.recipe_head.getProductBytype') }}',
                    type: 'get',
                    data: {
                        type: type,

                    },
                    success: function(response) {

                        product_select.empty();
                        let products = response.products;
                        product_select.append(`<option></option>`);
                        $.each(products, function(index, product) {
                            var newOption = new Option(product.code+'-'+product.name_ar+'-'+product.name_en, product.id + ',' +
                                product.code, false, false);
                            newOption.setAttribute('data-product-name', product
                            .name_en); // Add data-name attribute
                            newOption.setAttribute('data-product-code', product
                            .code); // Add data-code attribute
                            newOption.setAttribute('data-product-unit', product
                            .unit_id); // Add data-unit attribute
                            product_select.append(newOption); // Append the option
                            product_select.select2({}); // Reinitialize Select2
                        });


                    },
                    errors: function() {
                        alert('error');

                    },
                });



            });





            $("#submit-button").on("click", function(event) {
                event.preventDefault();
                var valid = true;
                $("form").find('input[required], select[required]').each(function() {
                    var elementValue = $(this).val();

                    // Check if the element value is empty or the default "Select an option" value
                    if (!elementValue || (this.tagName.toLowerCase() === 'select' &&
                            elementValue === '')) {
                        // Display an alert if the required field is empty
                        alert(elementValue);
                        alert($(this).attr('name'));
                        Swal.fire({
                            title: "{{ __('admin.Please fill in all required fields.') }}",
                            type: "warning",
                            confirmButtonClass: "btn btn-danger",
                        });
                        valid = false;
                        $(this).addClass('border border-danger');
                        return false; // Stop further processing
                    }


                });
                if (valid) {
                    $("form").submit();
                }



            });

            function trans_details(count) {
                return `<tr class="end-trans-div">
				
						<td>
						<select class="form-control custom-select product_type select-sm select2" name="product_type[]" required>
                            <option></option>
                            <option value="intermediate_product" >{{ __('admin.intermediate_product') }}</option>
                            <option value="material" >{{ __('admin.material') }}</option>
						</select>
    					</td>
					    <td>
				        
						<select class="form-control custom-select product_id select-sm select2" name="product_id[]" required>
						  <option></option>
                            @foreach ($products as $key => $product)
                            <option value="{{ $product->id . ',' . $product->code }}" data-product-unit="{{ $product->unit_id }}"  data-product-code="{{ $product->code }}" data-product-name="{{ $product->name_en }}" {{ old('product_id') == $product->id ? 'selected' : null }}>{{ $product->code }}</option>
                            @endforeach
						</select>
						<button type="button" class="btn btn-info btn-sm product_filter"><i class="fas fa-filter"></i></button>
					</td>
					<td><input class="form-control name input-sm" type="text"  name="name[]" value="{{ old('name') }}" required></td>
					
					<td>
					<select class="form-control custom-select unit_id select-sm select2" name="unit_id[]" required>
                        @foreach ($units as $key => $unit)
                        <option></option>
                        <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : null }}>{{  $unit->name_ar . ' - ' . $unit->name_en }}</option>
                        @endforeach
					</select>
					</td>
					<td><input type="text" step="1" min="1" class="form-control text-right quantity input-sm"  name="quantity[]" value="{{ old('quantity', 1) }}" required></td>
					<td><textarea class="form-control" name="note[]" rows="1"></textarea></td>
					<td><button type="button" class="btn btn-danger  btn-sm delete-trans-details-div"><i class="fa fa-trash"></i></button></td>
				</tr>`;
            }
            $("#trans-details-row").on('click', '#add-trans-details-div', function(e) {
                count++;
                e.preventDefault();
                $('#trans-details-row').append(trans_details(count));
                $('select').select2({
                    tags: true,
                    placeholder: "Chose one",
                    allowClear: true,
                    width: '60%'
                });
            });
            $("#trans-details-row").on('click', '.delete-trans-details-div', function(e) {
                e.preventDefault();
                $(this).parents('.end-trans-div').remove();
                calculate();
            });




            $("#invoice_number").on("change", function() {
                var code = $(this);
                $.ajax({
                    url: "{{ route('admin.recipe_head.checkInvoiceNumberHead') }}",
                    type: "get",
                    data: {
                        // _token: $("meta[name=csrf-token]").attr("content"),
                        code: code.val(),
                    },
                    success: function(response) {
                        if (response.message == '0') {
                            code.val("");
                            Swal.fire({
                                title: "{{ __('admin.Please write unique invoice Number.') }}",
                                type: "warning",
                                confirmButtonClass: "btn btn-danger",
                            });

                        } else {

                        }
                    }
                });
            });

            // $('.form-control').keypress(function (e) {
            $('form').on('keypress', '.form-control', function(e) {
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
                        $('#trans-details-row select').select2({
                            tags: true,
                            placeholder: "Chose one",
                            allowClear: true,
                            width: '60%'
                        });
                        $('.form-control').eq(index + 1).focus();
                    } else {
                        // Focus on the next input field
                        $('.form-control').eq(index + 1).focus();
                    }
                }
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
                return;
            }



            // Datepicker
            $('.fc-datepicker').datepicker({
                showOtherMonths: true,
                selectOtherMonths: true,
                // 		 dateFormat: 'dd-mm-yy'
                dateFormat: 'yy-mm-dd'
            });


        });

        function addDaysToDate(date_head, due_date, days) {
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
    <script src="{{ asset('public/backend/assets/plugins/datatable/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/backend/assets/plugins/datatable/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('public/backend/assets/js/table-data.js') }}"></script>
    <script src="{{ asset('public/backend/assets/plugins/datatable/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('public/backend/assets/plugins/datatable/fileexport/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('public/backend/assets/plugins/datatable/fileexport/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('public/backend/assets/plugins/datatable/fileexport/jszip.min.js') }}"></script>
    <script src="{{ asset('public/backend/assets/plugins/datatable/fileexport/pdfmake.min.js') }}"></script>
    <script src="{{ asset('public/backend/assets/plugins/datatable/fileexport/vfs_fonts.js') }}"></script>
    <script src="{{ asset('public/backend/assets/plugins/datatable/fileexport/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('public/backend/assets/plugins/datatable/fileexport/buttons.print.min.js') }}"></script>
    <script src="{{ asset('public/backend/assets/plugins/datatable/fileexport/buttons.colVis.min.js') }}"></script>
@endsection
