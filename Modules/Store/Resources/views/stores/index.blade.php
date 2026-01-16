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
<!--    @can('update_store')-->
<!--        <a class="btn ripple btn-info" href="#" id ="PublishOrUnpublish"><i class="fe fe-eye"></i> {{__('admin.publishOrUnpublish')}}</a>-->
<!--        @endcan-->
<!--    @can('delete_store')-->
        <!--<a class="btn ripple btn-danger" href="#" id ="deleteallselected"><i class="fe fe-trash"></i> {{__('admin.Delete_All')}}</a>-->
<!--        @endcan-->
<!--    @can('add_store')-->
<!--        <a class="btn ripple btn-primary" href="{{route('admin.stores.create')}}"><i class="fe fe-plus-circle"> </i>{{__('admin.Add')}}</a>-->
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
                        <h6 class="card-title mb-1">{{__('admin.Store')}}</h6>
                    </div>
                    <div class="col-4">
                        @can('update_store')
                            <a class="btn ripple btn-info" href="#" id ="PublishOrUnpublish"><i class="fe fe-eye"></i> {{__('admin.publishOrUnpublish')}}</a>
                            @endcan
                        @can('delete_store')
                            <!--<a class="btn ripple btn-danger" href="#" id ="deleteallselected"><i class="fe fe-trash"></i> {{__('admin.Delete_All')}}</a>-->
                            @endcan
                        @can('add_store')
                            <a class="btn ripple btn-primary" href="{{route('admin.stores.create')}}"><i class="fe fe-plus-circle"> </i>{{__('admin.Add')}}</a>
                        @endcan
                    </div>
                </div>
                </div>
                
                <div class="table-responsive">
                    <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                        <thead>
                            <tr>
                             <th><input type="checkbox" id="checkall"></th>
                            <th>{{__('admin.code')}} </th>
                                <th>{{__('admin.name')}} </th>
                                <th>{{__('admin.Status')}}</th>
                                <th>{{__('admin.Created_At')}} </th>
                                <th>{{__('admin.Edit')}}</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stores as $store)
                            <tr id="row{{$store->id}}">
                                <td><input type="checkbox" name="ids" class="checkboxclass" value="{{$store->id}}"></td>
                                <td>{{$store->code}}</td>
                                <td>{{session()->get('locale') == 'en' ? $store->name_en : $store->name_ar}}</td>
                                <td class="status">{{$store->status()}}</td>
                                <td>{{$store->created_at->format('Y-m-d') }}</td>
                                <td>
                                @can('update_store')
                                <a href="{{ route('admin.stores.edit', $store->id) }}" class="btn btn-primary btn-sm">
                                        <i class="fa fa-edit"></i>
                                </a>
                                @endcan
                                @can('delete_store')
                                @if($store->st_trans_heads_count == 0)
                                     <button type="button" onclick="deleteWithReason(this)" class="btn btn-danger btn-sm" data-form_id="delete_row_form_{{$store->id}}" data-deleted_reason_id="deleted_reason_{{$store->id}}">
                                        <i class="fa fa-trash" ></i>
                                    </button>
                                    @endif
                                    @endcan
                                    </td>
                                     @if($store->st_trans_heads_count == 0)
                                <form action="{{ route('admin.stores.destroy', $store->id) }}" method="post" id="delete_row_form_{{ $store->id }}" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                        <input type="hidden" name="deleted_reason" id="deleted_reason_{{ $store->id }}">
                                </form>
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
                url: "{{route('admin.store.delete')}}",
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
