@extends('layouts.dashboard')
@section('style')
    <style>
        .top-select .select2 {
            width: 100% !important;
        }

        .serial {
            width: 50px !important;
        }

        .select2 {
            width: 100% !important;
        }

        .product_id {
            width: 80% !important;
        }

        .unit_id {
            width: 120px !important;
        }

        .quantity {
            width: 70px !important;
        }

        .price {
            width: 75px !important;
        }

        .total_value {
            width: 90px !important;
        }

        .discount {
            width: 75px;
        }

        .tax {
            width: 75px;
        }

        .total_invoice {
            width: 90px !important;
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
    <form action="{{ route('admin.receive_prod_trans_heads.update', $recipe_head->id) }}" class="needs-validation" method="post"
        enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">
            <div class="col-lg-12 col-md-12">

                <div class="card custom-card">
                    <div class="card-body">
                        <div>
                            <h6 class="card-title mb-1">{{ __('admin.receive_prod_trans_heads') }}</h6>

                        </div>
                        <div class="row">
                            <div class="col-md-12 col-lg-12 col-xl-12">
                                <div class="card-body">
                                    <div class="row top-select">
                                        <div class="col-3">
                                            <div class="form-group">
                                                <p class="mg-b-10">{{ __('admin.Company') }}: </p>
                                                <select name="company_id_head" class="form-control company_id select2">

                                                    @foreach ($companies as $key => $company)
                                                        <option value="{{ $company->id }}"
                                                            {{ old('company_id', $recipe_head->company_id) == $company->id ? 'selected' : null }}>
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
                                                            {{ old('branch_id', $recipe_head->branch_id) == $branch->id ? 'selected' : null }}>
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
                                                        value="{{ old('date_head', $recipe_head->date) }}"
                                                        class="form-control fc-datepicker " placeholder="MM/DD/YYYY"
                                                        type="text" required>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-3">
                                            <div class="form-group">
                                                <label for="invoice_number">{{ __('admin.invoice_number') }}: </label>
                                                <input type="text" name="invoice_number" id="invoice_number"
                                                    value="{{ old('invoice_number', $recipe_head->invoice_number) }}"
                                                    class="form-control" required>
                                                @error('invoice_number')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="store_id_head">{{ __('admin.store') }}: </label>
                                                    <select name="store_id_head" id="store_id_head"
                                                        class="form-control select2">
                                                        @foreach ($stores as $key => $store)
                                                            <option value="{{ $store->id }}"
                                                                {{ old('store_id', $recipe_head->store_id) == $store->id ? 'selected' : null }}>
                                                                {{  $store->name_ar . ' - ' . $store->name_en }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('store_id_head')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="store_id_head">{{ __('admin.prodcut_trans') }}: </label>
                                                    <select name="prodcut_trans_id" id="prodcut_trans_id"
                                                        class="form-control select2">
                                                        <option></option>
                                                        @foreach ($prodcutTrans as $key => $PT)
                                                            <option value="{{ $key }}"
                                                                {{ old('prodcut_trans_id', $recipe_head->prodcut_trans_id) == $key ? 'selected' : null }}>
                                                                {{  $PT }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('prodcut_trans_id')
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
                                                <textarea name="note_head" class="form-control">{{ old('note_head', $recipe_head->note) }}</textarea>
                                                @error('note_head')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                    </div>


                                    <!--    <div class="form-group pt-4">-->
                                    <!--        <button type="button" type="submit" class="btn btn-primary">{{ __('admin.Update_StTransHead') }}</button>-->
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
                            <h6 class="card-name mb-1">{{ __('admin.StTransDetails') }}</h6>
                        </div>
                        <!-- Row -->
                        <div class="table-responsive">
                            <!--<table id="example-input" class="table table-bordered text-nowrap">-->
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>{{ __('admin.product') }}: </th>
                                        <th>{{ __('admin.code') }}: </th>
                                        <th>{{ __('admin.unit') }}: </th>
                                        <th>{{ __('admin.required_produced') }}:</th>
                                        <th>{{ __('admin.actual_quantity') }}:</th>
                                        <th>{{ __('admin.deviation') }}:</th>
                                    </tr>
                                </thead>
                                <tbody id="trans-details-row">
                                    <tr class="end-trans-div">
                                        <td><input class="form-control nameproduct input-sm" type="text" name="product"
                                                value="{{ ($recipe_head->product)?$recipe_head->product->name_ar:'' }}" required></td>
                                        <td><input class="form-control code input-sm" type="text" name="code"
                                            value="{{ $recipe_head->code }}" required></td>
                                        <td><input class="form-control unit input-sm" type="text" name="unit"
                                            value="{{ ($recipe_head->unit)?$recipe_head->unit->name_ar:'' }}" required></td>
                                        <td>
                                            <input type="text"
                                                class="form-control text-right quantity input-sm" name="quantity"
                                                value="{{ $recipe_head->quantity }}" required>
                                        </td>
                                        <td>
                                            <input type="text"
                                                class="form-control text-right actual_quantity input-sm" name="actual_quantity"
                                                value="{{ $recipe_head->actual_quantity }}" required>
                                        </td>
                                        <td>
                                            <input type="text"
                                                class="form-control text-right deviation input-sm" name="deviation"
                                                value="{{ $recipe_head->deviation }}" required>
                                        </td>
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
            <button type="button" id="submit-button" class="btn btn-primary">{{ __('admin.Update') }}</button>
        </div>



    </form>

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
                            var newOption = new Option(product.code+'-'+product.name_ar+'-'+product.name_en, product.id, false,
                                false);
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

                        $("#production_required").on('change', function() {
                let product_id_head = $("#product_id_head").val();
                let production_required = $("#production_required").val();
                if(product_id_head ===''){
                     Swal.fire({
                        title: "{{__('admin.product')}}",
                        type: "warning",
                        confirmButtonClass: "btn btn-danger",
                    });
                    $("#production_required").val('');
                    return ;
                }
                $("#used_recive_item").val(product_id_head.toString());
                $.ajax({
                    url: "{{ route('admin.prod_trans_head.get_recipe_details') }}",
                    type: "get",
                    data: {
                        // _token: $("meta[name=csrf-token]").attr("content"),
                        product_id_head: product_id_head,
                        production_required: production_required,
                    },
                    success: function(response) {
                        // console.log(response);
                        if (response.length != 0) {
                            $('#trans-details-row').html(response);
                            $('#trans-details-row select').select2({
                                tags: true,
                                placeholder: "Chose one",
                                allowClear: false,
                                width: '60%'
                            });
                        }



                    }
                });
            });


            $('.actual_quantity').on('input', function(){
                var actual_quantity = $(this).val();
                var quantity = $('.quantity').val();
                var deviation =  quantity - actual_quantity;
                $('.deviation').val(deviation);
            }); 

            $("#prodcut_trans_id").on("change", function() {
                var id = $(this).val();
                $.ajax({
                    url: "{{ route('admin.receive_prod_trans_heads.getproductTrans') }}",
                    type: "post",
                    data: {
                        _token: $("meta[name=csrf-token]").attr("content"),
                        id: id,
                    },
                    success: function(response) {
                        $('.nameproduct').val(response.name);
                        $('.code').val(response.code);
                        $('.unit').val(response.unit);
                        $('.quantity').val(response.production_required);
                    }
                });
            });



            $("#submit-button").on("click", function(event) {
                event.preventDefault();
                var valid = true;
                $("form").find('input[required], select[required]').each(function() {
                    var elementValue = $(this).val();
                    // alert(elementValue);
                    // Check if the element value is empty or the default "Select an option" value
                    if (!elementValue || (this.tagName.toLowerCase() === 'select' &&
                            elementValue === '')) {
                        // Display an alert if the required field is empty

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




            var old_serial = $("#invoice_number").val();
            $("#invoice_number").on("change", function() {
                var serial = $(this);
                $.ajax({
                    url: "{{ route('admin.recipe_head.checkInvoiceNumberHead') }}",
                    type: "get",
                    data: {
                        // _token: $("meta[name=csrf-token]").attr("content"),
                        serial: serial.val(),
                    },
                    success: function(response) {
                        if (response.message == '0') {
                            serial.val(old_serial);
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

            $('form').on('keypress', '.form-control', function(e) {
                // Check if the pressed key is Enter (key code 13)
                if (e.which === 13) {
                    // Prevent the default behavior of the Enter key (form submission)
                    e.preventDefault();

                    // Find the index of the current input field
                    var index = $('.form-control').index(this);

                    if (index === $('.form-control').length - 1) {
                        // Show an alert indicating that it's the last input field
                        $('#trans-details-row').append(trans_details());
                        $('select').select2();
                        $('.form-control').eq(index + 1).focus();

                    } else {
                        // Focus on the next input field
                        $('.form-control').eq(index + 1).focus();
                    }
                }
            });




            // Datepicker
            $('.fc-datepicker').datepicker({
                showOtherMonths: true,
                selectOtherMonths: true,
                // 		 dateFormat: 'dd-mm-yy'
                dateFormat: 'yy-mm-dd'
            });




        });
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
