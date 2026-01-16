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
                        <h6 class="card-title mb-1">{{__('admin.receive_prod_trans_heads')}}</h6>
                    </div>
                    <div class="col-4">
                             @can('update_prod_trans_head')
                                <a class="btn ripple btn-info" href="#" id ="publishOrUnpublish"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</a>
                                @endcan
                            @can('delete_prod_trans_head')
                                <!--<a class="btn ripple btn-danger" href="#" id ="deleteallselected"><i class="fe fe-trash"></i>{{__('admin.Delete_All')}}</a>-->
                                @endcan
                            @can('add_prod_trans_head')
                                <a class="btn ripple btn-primary" href="{{route('admin.receive_prod_trans_heads.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.Add')}}</a>
                            @endcan
                    </div>
                </div>
                </div>
            <div class="card-body">
                
            </div>
        </div>
        <div class="card custom-card overflow-hidden">
            <div class="card-body">
               
                   
                <div class="table-responsive">
                    <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                        <thead>
                            <tr>
                             <!--<th><input type="checkbox" id="checkall"></th>-->
                                <th>{{__('admin.date')}} </th>
                                <th>{{__('admin.invoice number')}} </th>
                                <th>{{__('admin.note')}} </th>
                                <th>{{__('admin.Edit')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recipe_prod_heads as $recipe_prod_head)
                             <tr id="row{{$recipe_prod_head->id}}" class="{{($recipe_prod_head->post) == 0 ? '' : 'bg-success'}}">
                                <!--<td><input type="checkbox" name="ids" class="checkboxclass" value="{{$recipe_prod_head->id}}"></td>-->
                                <td class="">{{$recipe_prod_head->date }}</td>
                                <td class="">{{$recipe_prod_head->invoice_number}}</td>
                                <td class="text-right width40">{{$recipe_prod_head->note}}</td>

                                <td>
                                 @can('update_prod_trans_head')
                                <a href="{{ route('admin.receive_prod_trans_heads.edit', $recipe_prod_head->id) }}" class="btn btn-primary btn-sm">
                                        <i class="fa fa-edit"></i>
                                </a>
                                
                                @endcan
                                @can('delete_prod_trans_head')
                                     <button type="button" onclick="deleteWithReason(this)" class="btn btn-danger btn-sm" data-form_id="delete_row_form_{{$recipe_prod_head->id}}" data-deleted_reason_id="deleted_reason_{{$recipe_prod_head->id}}">
                                        <i class="fa fa-trash" ></i>
                                    </button>
                                    @endcan

                                    
                                    </td>
                                <form action="{{ route('admin.receive_prod_trans_heads.destroy', $recipe_prod_head->id) }}" method="post" id="delete_row_form_{{ $recipe_prod_head->id }}" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="deleted_reason" id="deleted_reason_{{ $recipe_prod_head->id }}">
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
                url: "{{route('admin.prod_trans_head.delete')}}",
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
             $("#PublishOrUnpublish").click(function(e){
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
        
             $.ajax({
                url: "{{route('admin.prod_trans_head.publish_or_unpublish')}}",
                type: "put",
                data: {
                    _token: $("meta[name=csrf-token]").attr("content"),
                    ids: allids,
                },
                success: function(response){
                    $.each(allids,function(key,val){
                        $("#row"+val).children('td.status').text(response.array[val]);
                    });
                }
            });
        	
            
        });
         
    });
</script>


@endsection
