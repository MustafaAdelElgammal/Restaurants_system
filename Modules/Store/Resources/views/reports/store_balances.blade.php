@extends('admin::layouts.admin')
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
                    <h6 class="card-title mb-1">{{__('admin.store_balances')}}</h6>

                </div>
              
                <form action="{{ route('admin.product.store_balances') }}" method="get">
                <div class="row">
                    <div class="col-lg-2">
                        <div class="mg-b-20">
                            <label for="date">{{__('admin.date')}}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fe fe-calendar lh--9 op-6"></i>
                                    </div>
                                </div>
                                <input  id="date" name="date" value="{{ old('date',request()->input('date'))}}" class="form-control fc-datepicker " placeholder="MM/DD/YYYY" type="text" >
                            </div>
                        </div>
                    </div>
                     <div class="col-2">
                        <label for="store_id">{{__('admin.store_id')}}: <span class="tx-danger"></span></label>
                        <select name="store_id" id="store_id" class="form-control select2" required>
                            <option></option>
                            @foreach($stores as $store)
                            <option value="{{$store->id}}" {{old('store_id', request()->input('store_id')) == ($store->id) ? 'selected' : ''}}>{{$store->id .' - '. $store->name_ar .' - '. $store->name_en}}</option>
                            @endforeach
                        </select>
                        @error('store_id')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    <div class="col-md-2 col-lg-2 col-xl-2">
                            <div class="form-group">
                                <label for="brand">{{ __('admin.brand') }}: </label>
                                <select name="brand" id="brand" class="form-control select2">
                                    <option></option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}" {{request()->input('brand') == $brand->id ? 'selected' : '' }}>
                                            {{ session()->get('locale') == 'en' ? $brand->name_en : $brand->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-lg-2 col-xl-2">
                            <div class="form-group">
                                <label for="product_category">{{ __('admin.product_category') }}: </label>
                                <select name="product_category" id="product_category" class="form-control select2">
                                    <option></option>
                                     @foreach ($product_categories as $product_category)
                                        <option value="{{ $product_category->id }}" {{request()->input('product_category') == $product_category->id ? 'selected' : '' }}>
                                            {{ session()->get('locale') == 'en' ? $product_category->name_en : $product_category->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-lg-2 col-xl-2">
                            <div class="form-group">
                                <label for="product_sub_category">{{ __('admin.product_sub_category') }}: </label>
                                <select name="product_sub_category" id="product_sub_category"
                                    class="form-control select2">
                                    <option></option>
                                     @foreach ($product_sup_categories as $product_sup_category)
                                        <option value="{{ $product_sup_category->id }}" {{request()->input('product_sub_category') == $product_sup_category->id ? 'selected' : '' }}>
                                            {{ session()->get('locale') == 'en' ? $product_sup_category->name_en : $product_sup_category->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                     <div class="col-2">
                        <label for="zero_balances">{{__('admin.zero_balances')}}: <span class="tx-danger"></span></label>
                        <select name="zero_balances" id="zero_balances" class="form-control select2" >
                            <option></option>
                            <option value="1" {{old('zero_balances', request()->input('zero_balances')) == '1' ? 'selected' : ''}}>{{__('admin.balances_zero')}}</option>
                            <option value="2" {{old('zero_balances', request()->input('zero_balances')) == '2' ? 'selected' : ''}}>{{__('admin.minus')}}</option>
                        </select>
                        @error('zero_balances')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    
                     
                  
                      {{--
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
                   
                    
                      <div class="col-6">
                        <label for="product_from">{{__('admin.product_from')}}: <span class="tx-danger"></span></label>
                        <select name="product_from" id="product_from" class="form-control select2" required>
                            <option></option>
                            @foreach($products as $product)
                            <option value="{{$product->id.','.$product->start_quantity}}" {{old('product_from', request()->input('product_from')) == ($product->id.','.$product->start_quantity) ? 'selected' : ''}}>{{$product->id .' - '. $product->name_ar .' - '. $product->name_en}}</option>
                            @endforeach
                        </select>
                        @error('product_from')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                     <div class="col-6">
                        <label for="store_id">{{__('admin.store_id')}}: <span class="tx-danger"></span></label>
                        <select name="store_id" id="store_id" class="form-control select2">
                            <option></option>
                            @foreach($stores as $store)
                            <option value="{{$store->id}}" {{old('store_id', request()->input('store_id')) == ($store->id) ? 'selected' : ''}}>{{$store->id .' - '. $store->name_ar .' - '. $store->name_en}}</option>
                            @endforeach
                        </select>
                        @error('store_id')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                    
                    
                     <div class="col-6">
                        <label for="product_to">{{__('admin.product_to')}}: <span class="tx-danger"></span></label>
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
                                <th>{{__('admin.code')}} </th>
                                <th>{{__('admin.name')}} </th>
                                <th>{{__('admin.start_quantity')}} </th>
                                <th>{{__('admin.min_quantity')}} </th>
                                <th>{{__('admin.max_quantity')}} </th>
                                <th>{{__('admin.reorderd_quantity')}} </th>
                                <th>{{__('admin.current_balance')}} </th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            
                            @foreach($products as $product)


                             <tr>
                                <td >{{$product->code }}</td>
                                <td >{{session()->get('locale')=='en' ? $product->name_en : $product->name_ar}}</td>
                                <td >{{$product->start_quantity}}</td>
                                <td >{{$product->min_quantity}}</td>
                                <td >{{$product->max_quantity}}</td>
                                <td >{{$product->reorder_quantity}}</td>
                                <td >{{$product->store_current_balance}}</td>
                               

                            </tr>
                             

                            @endforeach
                          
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
    $(function(){
            @include('partial.backend.product_filter_script')

           var head = "{{__('admin.store_balances')}}"; // Get the selected option's text
           var selected_store_name = $("#store_id option:selected").text(); // Get the selected option's text
        var parts = selected_store_name.split('-'); // Split the text by the hyphen
        var selected_store_name = ''; // Initialize the resulting string
        for (let i = 0; i < parts.length - 1; i++) {
            selected_store_name += `${parts[i].trim()} - `;
        }
        selected_store_name += `${parts[parts.length -1].trim()} `;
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
                            <h5>{{__('admin.store_id')}} :${selected_store_name}<h5/>
                            <h5>{{__('admin.zero_balances')}} : {{request()->input('zero_balances') ? __('admin.yes') : __('admin.no')}}<h5/>
                            </div>`);
                        

                     $(win.document.body).find( 'table' )
                            .addClass( 'compact' )
                            .css( 'font-size', 'inherit' );
                             setTimeout(() => {
                                win.print();
                            }, 1000);
                    }
                }, {
                        extend: 'excel',
                        text: 'Excel',
                        filename: `${head} ' ' ${selected_store_name}`, // Specify the file name
                        title: `${selected_store_name}`,   // Title of the table in the Excel file
                        },'colvis'
            ]
    });

    // Datepicker
	$('.fc-datepicker').datepicker({
		showOtherMonths: true,
		selectOtherMonths: true,
		 dateFormat: 'dd-mm-yy'
// 		 dateFormat: 'yy-mm-dd'
	}); 

    });
</script>


@endsection
