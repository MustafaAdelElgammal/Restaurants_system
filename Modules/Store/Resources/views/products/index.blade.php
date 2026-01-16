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
<!--    <div class="btn btn-list">-->
<!--    @can('update_product')-->
<!--        {{--<a class="btn ripple btn-info" href="#" id ="PublishOrUnpublish"><i class="fe fe-eye"></i> {{__('admin.publishOrUnpublish')}}</a>--}}-->
<!--        @endcan-->
<!--    @can('delete_product')-->
        <!--{{--<a class="btn ripple btn-danger" href="#" id ="deleteallselected"><i class="fe fe-trash"></i> {{__('admin.Delete_All')}}</a>--}}-->
<!--        @endcan-->
<!--    @can('add_product')-->
<!--        <a class="btn ripple btn-primary" href="{{route('admin.products.create')}}"><i class="fe fe-plus-circle"> </i>{{__('admin.Add_Product')}}</a>-->
<!--    @endcan-->

<!--    </div>-->
<!--</div>-->
</div>
<!-- End Page Header -->
<!-- Row -->
<div class="row">
    <div class="col-lg-12">
        <div class="card custom-card overflow-hidden">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h6 class="card-title mb-1">{{__('admin.Product')}}</h6>
                    </div>
                    <div class="col-4">
                        @can('update_product')
                            <a class="btn ripple btn-info" href="#" id ="PublishOrUnpublish"><i class="fe fe-eye"></i> {{__('admin.publishOrUnpublish')}}</a>
                            @endcan
                        @can('delete_product')
                            <!--{{--<a class="btn ripple btn-danger" href="#" id ="deleteallselected"><i class="fe fe-trash"></i> {{__('admin.Delete_All')}}</a>--}}-->
                            @endcan
                        @can('add_product')
                            <a class="btn ripple btn-primary" href="{{route('admin.products.create')}}"><i class="fe fe-plus-circle"> </i>{{__('admin.Add_Product')}}</a>
                        @endcan
                    </div>
                </div>
                </div>
            <div class="card-body">
               
                <div class="table-responsive">
                    <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                        <thead>
                            <tr>
                             <th><input type="checkbox" id="checkall"></th>
                            <th>{{__('admin.code')}} </th>
                                <!--<th>{{__('admin.name_en')}} </th>-->
                                <th>{{__('admin.name')}} </th>
                                <th>{{__('admin.brand')}} </th>
                                <th>{{__('admin.product_category')}} </th>
                                <th>{{__('admin.product_sub_category')}} </th>
                                <th>{{__('admin.type')}} </th>
                                <th>{{__('admin.price')}} </th>
                                <th>{{__('admin.bar_code')}} </th>
                                <th>{{__('admin.Status')}}</th>
                                <th>{{__('admin.Edit')}}</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr id="row{{$product->id}}">
                                <td><input type="checkbox" name="ids" class="checkboxclass" value="{{$product->id}}"></td>
                                <td>{{$product->code}}</td>
                                <!--<td>{{$product->name_en}}</td>-->
                                <td><a href="{{ route('admin.products.edit', $product->id) }}"> {{session()->get('locale') == 'en' ? $product->name_en : $product->name_ar}} </a></td>
                                <td>{{($product->Brand)?(session()->get('locale')=='ar')?$product->Brand->name_ar:$product->Brand->name_en:''}}</td>
                                <td>{{($product->product_category)?(session()->get('locale')=='ar')?$product->product_category->name_ar : $product->product_category->name_en:'' }}</td>
                                <td>{{($product->product_sub_category)?(session()->get('locale')=='ar')?$product->product_sub_category->name_ar : $product->product_sub_category->name_en:''}}</td>
                                <td>{{__('admin.'.$product->type)}}</td>
                                <td>{{number_format($product->price,2)}}</td>
                                <td>
                                    @if($product->barcode) 
                                    <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($product->barcode, 'C39+') }}" alt="barcode"   />
                                    <h5>{{$product->barcode }}</h5>
                                    @endif
                                </td>
                                <td class="status">{{$product->status()}}</td>
                                <td>
                                @can('update_product')
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary btn-sm">
                                        <i class="fa fa-edit"></i>
                                </a>
                                @endcan
                                @can('delete_product')
                                @if($product->st_trans_details_count == 0)
                                   <button type="button" onclick="deleteWithReason(this)" class="btn btn-danger btn-sm" data-form_id="delete_row_form_{{$product->id}}" data-deleted_reason_id="deleted_reason_{{$product->id}}">
                                        <i class="fa fa-trash" ></i>
                                    </button>
                                    @endif
                                    @endcan
                                    </td>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="post" id="delete_row_form_{{ $product->id }}" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="deleted_reason" id="deleted_reason_{{ $product->id }}">

                                </form>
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
        $('#checkall').click(function(){
            $(".checkboxclass").prop('checked',$(this).prop('checked'));
        });

        $("#deleteallselected").click(function(e){
            e.preventDefault();
            var allids = [];
            $("input:checkbox[name=ids]:checked").each(function(){
                allids.push($(this).val());
            });
            if(allids.length == 0){
                  Swal.fire({
		        title: '{{__('admin.palese_select_row!')}}',
		        type: 'warning',
		        closeOnConfirm: false
		            });
                return ;
            }
             Swal.fire({
		        title: '{{__('admin.Are_you_sure?')}}',
		        text: '{{__('admin.Your_will_not_be_able_to_recover_this_imaginary_file!')}}',
		        type: 'warning',
		        showCancelButton: true,
		        confirmButtonClass: 'btn btn-danger',
		        confirmButtonText: '{{__('admin.Yes,_delete_it!')}}',
                showCancelButtonText: '{{__('admin.Cancel!')}}',
		        closeOnConfirm: true,
		},
		function(){
             $.ajax({
                url: "{{route('admin.product.delete')}}",
                type: "DELETE",
                data: {
                    _token: $("meta[name=csrf-token]").attr("content"),
                    ids: allids,
                },
                success: function(response){
                    $.each(allids,function(key,val){
                        $("#row"+val).remove();
                    });
                }
            });
        	}
        );
            
        });


         


    });
</script>

@endsection
