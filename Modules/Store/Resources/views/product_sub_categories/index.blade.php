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
<!--      @can('update_acc_account')-->
<!--        <a class="btn ripple btn-info" href="#" id ="publishOrUnpublish"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</a>-->
<!--        @endcan-->
<!--    @can('delete_acc_account')-->
        <!--<a class="btn ripple btn-danger" href="#" id ="deleteallselected"><i class="fe fe-trash"></i>{{__('admin.Delete_All')}}</a>-->
<!--        @endcan-->
<!--    @can('add_acc_account')-->
<!--        <a class="btn ripple btn-primary" href="{{route('admin.product_sub_categories.create',['type'=>$type])}}"><i class="fe fe-plus-circle"></i> {{__('admin.Add_ProductCategory')}}</a>-->
<!--    @endcan-->

<!--    </div>-->
<!--</div>-->
<!-- End Page Header -->
<!-- Row -->
<div class="row">
    <div class="col-lg-12">
        <div class="card custom-card overflow-hidden">
            <div class="card-body">
                <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h6 class="card-title mb-1">{{__('admin.ProductSubCategory')}}</h6>
                    </div>
                    <div class="col-4">
                            <a class="btn ripple btn-info" href="#" id ="PublishOrUnpublish"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</a>
                       
                            <a class="btn ripple btn-primary" href="{{route('admin.product_sub_categories.create',['type'=>$type])}}"><i class="fe fe-plus-circle"></i> {{__('admin.Add')}}</a>
                    </div>
                </div>
                </div>
                
                <div class="table-responsive">
                    <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                        <thead>
                            <tr>
                             <th><input type="checkbox" id="checkall"></th>
                                <th>{{__('admin.code')}} </th>
                                <!--<th>{{__('admin.Name_En')}} </th>-->
                                <th>{{__('admin.Name')}} </th>
                                <th>{{__('admin.brand')}}</th>
                                <th>{{__('admin.product_category')}} </th>
                              
                                <th>{{__('admin.Status')}}</th>
                                <th>{{__('admin.type')}} </th>
                                <th>{{__('admin.Edit')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($product_categories as $product_category)
                             <tr id="row{{$product_category->id}}">
                                <td><input type="checkbox" name="ids" class="checkboxclass" value="{{$product_category->id}}"></td>
                                <td>{{$product_category->code}}</td>
                                <!--<td>{{$product_category->name_en}}</td>-->
                                <td>{{session()->get('locale') == 'en' ? $product_category->name_en : $product_category->name_ar}}</td>
                                <td>{{($product_category->brand)?(session()->get('locale')=='ar')?$product_category->brand->name_ar:$product_category->brand->name_en:''}}</td>
                                <td>{{($product_category->category)?(session()->get('locale')=='ar')?$product_category->category->name_ar:$product_category->category->name_en:''}}</td>
                             
                                <td>{{$product_category->status()}}</td>
                                <td>{{__('admin.'.$product_category->type) }}</td>
                                <td>
                                <a href="{{ route('admin.product_sub_categories.edit', $product_category->id) }}" class="btn btn-primary btn-sm">
                                        <i class="fa fa-edit"></i>
                                </a>
                                
                                    </td>
                                <form action="{{ route('admin.product_sub_categories.destroy', $product_category->id) }}" method="post" id="delete_row_form_{{ $product_category->id }}" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="deleted_reason" id="deleted_reason_{{ $product_category->id }}">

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
		
            
        });

    });
</script>


@endsection
