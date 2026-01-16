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
   
<!--    <div class="btn btn-list">-->
  
   

<!--    </div>-->
<!--</div>-->
<!-- End Page Header -->
<!-- Row -->
<div class="row">
    <div class="col-lg-12">
        <div class="card custom-card overflow-hidden">
             <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h6 class="card-title mb-1">{{__('admin.Brand')}}</h6>
                    </div>
                    <div class="col-4">
                        
                          @can('update_brand')
                            <a class="btn ripple btn-info" href="#" id="PublishOrUnpublish"><i class="fe fe-eye"></i> {{__('admin.publishOrUnpublish')}}</a>
                            @endcan
                             @can('add_brand')
                            <a class="btn ripple btn-primary mb-1" href="{{route('admin.brands.create')}}"><i class="fe fe-plus-circle"> </i>{{__('admin.Add_Brand')}}</a>
                        @endcan
                        @can('delete_brand')
                            <!--<a class="btn ripple btn-danger" href="#" id ="deleteallselected"><i class="fe fe-trash"></i> {{__('admin.Delete_All')}}</a>-->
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
                                <th>{{__('admin.Status')}}</th>
                                <th>{{__('admin.type')}} </th>
                                <th>{{__('admin.Edit')}}</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($brands as $brand)
                            <tr id="row{{$brand->id}}">
                                <td><input type="checkbox" name="ids" class="checkboxclass" value="{{$brand->id}}"></td>
                                <td>{{$brand->code}}</td>
                                <!--<td>{{$brand->name_en}}</td>-->
                                <td>{{session()->get('locale') == 'en' ? $brand->name_en : $brand->name_ar}}</td>
                                <td class="status">{{$brand->status()}}</td>
                                <td>{{__('admin.'.$brand->type) }}</td>
                                <td>
                                @can('update_brand')
                                <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn btn-primary btn-sm">
                                        <i class="fa fa-edit"></i>
                                </a>
                                @endcan
                                @can('delete_brand')
                                @if(!collect($brand->products)->pluck('st_trans_details_count')->contains(fn($count) => $count > 0))
                                <button type="button" onclick="deleteWithReason(this)" class="btn btn-danger btn-sm" data-form_id="delete_row_form_{{$brand->id}}" data-deleted_reason_id="deleted_reason_{{$brand->id}}">
                                        <i class="fa fa-trash" ></i>
                                    </button>
                                   @endif
                                    @endcan
                                    </td>
                                <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="post" id="delete_row_form_{{ $brand->id }}" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="deleted_reason" id="deleted_reason_{{ $brand->id }}">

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
		{{--
// 		function(){
//              $.ajax({
//                 url: "{{route('admin.slider.delete')}}",
//                 type: "DELETE",
//                 data: {
//                     _token: $("meta[name=csrf-token]").attr("content"),
//                     ids: allids,
//                 },
//                 success: function(response){
//                     $.each(allids,function(key,val){
//                         $("#row"+val).remove();
//                     });
//                 }
//             });
//         	}
--}}
        );
            
        });


         


    });
</script>

@endsection
