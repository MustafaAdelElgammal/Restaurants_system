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
<div class="row" id="storageIframe">
    <div class="col-lg-12">
        <div class="card custom-card overflow-hidden">
            <div class="card-body">
                
                <div>
                    <h6 class="card-title mb-1">{{__('admin.storage_limit_reports')}}</h6>

                </div>
              
                <form action="{{ route('admin.product.storage_limit_reports') }}" method="get">
                <div class="row">
                     <div class="col-3">
                        <label for="report_type">{{__('admin.report_type')}}: <span class="tx-danger"></span></label>
                        <select name="report_type" id="report_type" class="form-control select2" required>
                            <option></option>
                            <option value="min_quantity" {{old('report_type', request()->input('report_type')) == 'min_quantity' ? 'selected' : ''}}>{{__('admin.min_quantity')}}</option>
                            <option value="max_quantity" {{old('report_type', request()->input('report_type')) == 'max_quantity' ? 'selected' : ''}}>{{__('admin.max_quantity')}}</option>
                            <option value="reorder_quantity" {{old('report_type', request()->input('report_type')) == 'reorder_quantity' ? 'selected' : ''}}>{{__('admin.reorder_quantity')}}</option>
                        </select>
                        @error('report_type')<span class="text-danger">{{ $message }}</span>@enderror
                    </div>
                     
                    <div class="col-lg-3">
                        <div class="mg-b-20">
                            <label for="date">{{__('admin.date')}}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fe fe-calendar lh--9 op-6"></i>
                                    </div>
                                </div>
                                <input  id="date" name="date" value="{{ old('date',date('Y-m-d'))}}" class="form-control fc-datepicker " placeholder="MM/DD/YYYY" type="text" >
                            </div>
                        </div>
                    </div>
                    <!--<div class="col-lg-3">-->
                    <!--    <div class="mg-b-20">-->
                    <!--        <label for="date_to">{{__('admin.date_to')}}</label>-->
                    <!--        <div class="input-group">-->
                    <!--            <div class="input-group-prepend">-->
                    <!--                <div class="input-group-text">-->
                    <!--                    <i class="fe fe-calendar lh--9 op-6"></i>-->
                    <!--                </div>-->
                    <!--            </div>-->
                                
                    <!--            <input id="date_to" name="date_to" value="{{ old('date_to', request()->input('date_to'))}}" class="form-control fc-datepicker " placeholder="MM/DD/YYYY" type="text" >-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                   
                    
                     {{-- <div class="col-6">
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
                                @if(request()->input('report_type') == 'min_quantity')
                                <th>{{__('admin.min_quantity')}} </th>
                                @elseif(request()->input('report_type') == 'max_quantity')
                                <th>{{__('admin.max_quantity')}} </th>
                                @else
                                <th>{{__('admin.reorderd_quantity')}} </th>
                                @endif
                                <th>{{__('admin.current_balance')}} </th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            
                            @foreach($products as $product)
                            @php
                            $current_balance = $product->getTotalBalance() + \Modules\Store\Entities\ProductStore::where('product_id',$product->id)->sum('start_quantity');
                            $display = 'd-none';
                            if(request()->input('report_type') == 'max_quantity' && $current_balance > $product->max_quantity){
                                $display = '';
                                
                            }
                            elseif(request()->input('report_type') == 'reorder_quantity' && $current_balance <= $product->reorder_quantity){
                                $display = '';

                            }
                            elseif(request()->input('report_type') == 'min_quantity' && $current_balance < $product->min_quantity){
                                $display = '';

                            }
                             @endphp
                             <tr class="{{$display}}">
                                <td >{{$product->code }}</td>
                                <td >{{session()->get('locale')=='en' ? $product->name_en : $product->name_ar}}</td>
                                @if(request()->input('report_type') == 'min_quantity')
                                <td >{{$product->min_quantity}}</td>
                                @elseif(request()->input('report_type') == 'max_quantity')
                                <td >{{$product->max_quantity}}</td>
                                @else
                                <td >{{$product->reorder_quantity}}</td>
                                @endif
                                <td >{{ $current_balance}}</td>
                               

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
        	     var head = "{{__('admin.storage_limit_reports')}}"; // Get the selected option's text
                var selected_report_type_name = $("#report_type option:selected").text(); // Get the selected option's text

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
                            <h5>{{__('admin.report_type')}} : ${selected_report_type_name}<h5/>
                            <h5>{{__('admin.date_from')}} : {{request()->input('date')}}<h5/>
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
                        filename: `${head} ' ' ${selected_report_type_name}`, // Specify the file name
                        title: `${selected_report_type_name}`,   // Title of the table in the Excel file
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
