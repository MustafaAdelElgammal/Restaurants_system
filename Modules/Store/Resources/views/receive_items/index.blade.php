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
<!--      @can('update_receive_item')-->
        <!--<a class="btn ripple btn-info" href="#" id ="publishOrUnpublish"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</a>-->
<!--        @endcan-->
<!--    @can('delete_receive_item')-->
        <!--<a class="btn ripple btn-danger" href="#" id ="deleteallselected"><i class="fe fe-trash"></i>{{__('admin.Delete_All')}}</a>-->
<!--        @endcan-->
<!--    @can('add_receive_item')-->
<!--        <a class="btn ripple btn-primary" href="{{route('admin.receive_items.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.Add_StTransHead')}}</a>-->
<!--    @endcan-->

<!--    </div>-->
<!--</div>-->
</div>
<!-- End Page Header -->
<!-- Row -->
<div class="row">
    <div class="col-lg-12">
        <div class="card custom-card overflow-hidden">
            <div class="card-body">
                 <div class="row">
                      <div class="col-12">
                      @can('add_receive_item')
                        <a class="btn ripple btn-primary mt-3" href="{{route('admin.receive_items.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.Add_StTransHead')}}</a>
                    @endcan
            </div>
                <div class="col-12">
                  <form action="{{ route('admin.receive_items.index') }}" method="get">
                           <div class="row">
                    <div class="col-lg-2">
                        <div class="mg-b-20">
                            <label for="date_from">{{__('admin.date_from')}}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fe fe-calendar lh--9 op-6"></i>
                                    </div>
                                </div>
                                <input  id="date_from" name="date_from" value="{{ old('date_from', request()->input('date_from'))}}" class="form-control fc-datepicker " placeholder="MM/DD/YYYY" type="text" >
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2">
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
                    
                                    
                   
                         <div class="col-2">
                                        <div class="form-group">
                                            <label for="fromorto">{{__('admin.fromorto')}}: </label><span class="text-danger">*</span>
                                            <select name="fromorto" id="fromorto" class="form-control select2" required>
                                                <option></option>
                                                <option value="vendor" {{ old('fromorto',request()->input('fromorto')) == 'vendor' ? 'selected' : '' }}>{{__('admin.vendor')}}</option>
                                                <option value="client" {{ old('fromorto',request()->input('fromorto')) == 'client' ? 'selected' : '' }}>{{__('admin.client')}}</option>
                                                <option value="store" {{ old('fromorto',request()->input('fromorto')) == 'store' ? 'selected' : '' }}>{{__('admin.store')}}</option>
                                                <option value="employee" {{ old('fromorto',request()->input('fromorto')) == 'employee' ? 'selected' : '' }}>{{__('admin.employee')}}</option>
                                            </select>
                                            @error('fromorto')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                     
                                    </div> 
                                    
                                    <div class="col-3">
                                          <div class="form-group">
                                            <label for="party_id">{{__('admin.party_id')}}: </label><span class="text-danger">*</span>
                                            <select name="party_id" id="party_id"  class="form-control select2" >
                                                <option></option>
                                                <option></option>
                                                @foreach($parties as $key => $party)
    
                                                <option value="{{$party->id.',$party->type'}}" {{ old('party_id',explode(',', request()->input('party_id'))[0]) == $party->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? ($party->code .' - '.$party->name_ar) :  ($party->code .' - '. $party->name_en)}}</option>
                                                @endforeach
                                                
                        
                                            </select>
                                            @error('party_id')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                         
                                         
                                    </div>
                                     <div class="col-3">
                                      <div class="form-group">
                                            <label for="store_id" id="store_id">{{__('admin.store')}}: </label><span class="text-danger">*</span>
                                            <select name="store_id" id="store_id"  class="form-control select2" >
                                                @foreach($stores as $key => $store)
                                                <option value="{{$store->id}}" {{ old('store_id',request()->input('store_id')) == $store->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? ($store->code .' - '.$store->name_ar) :  ($store->code .' - '.$store->name_en)}}</option>
                                                @endforeach
    
                                            </select>
                                            @error('store_id')<span class="text-danger">{{ $message }}</span>@enderror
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
                     </div>    
               
            </div>
            </div>
        </div>
        <div class="card custom-card overflow-hidden">
            <div class="card-body">
                <div>
                    <h6 class="card-title mb-1">{{__('admin.ReceiveItem')}}</h6>

                </div>
                <div class="table-responsive">
                    <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                        <thead>
                            <tr>
                             <!--<th><input type="checkbox" id="checkall"></th>-->
                                <th>{{__('admin.date')}} </th>
                                <th>{{__('admin.invoice_number')}} </th>
                                @if($configuration->company_type == 'Ship_cust_clearance')
                                    <th>{{__('admin.operation_number')}} </th>
                                @endif
                                <th>{{__('admin.trans_type')}} </th>
                                <th>{{__('admin.type')}} </th>
                                <th>{{__('admin.fromorto')}} </th>
                                <th>{{__('admin.fromorto')}} </th>
                                @if($configuration->company_type == 'Ship_cust_clearance')
                                <th>{{__('admin.financial_disclosure')}} </th>
                                @endif
                                <th>{{__('admin.note')}} </th>
                                <th>{{__('admin.status_case')}} </th>
                                <th>{{__('admin.Edit')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($receive_items as $receive_item)
                            @php
                            $diff = $receive_item->credit_amount - $receive_item->debit_amount;
                            @endphp
                             <tr id="row{{$receive_item->id}}" class="{{($receive_item->post) == 0 ? '' : 'bg-success'}}">
                                <!--<td><input type="checkbox" name="ids" class="checkboxclass" value="{{$receive_item->id}}"></td>-->
                                <td class="">{{$receive_item->date }}</td>
                                <td class="">
                                    @can('update_receive_item')<a href="{{ route('admin.receive_items.edit', $receive_item->id) }}" > {{$receive_item->invoice_number }} </a>
                                    @else
                                        {{$receive_item->invoice_number }}
                                    @endcan
                                    
                                    
                                </td>
                                @if($configuration->company_type == 'Ship_cust_clearance')
                                    <td class="">
                                        @can('update_receive_item')<a href="{{ route('admin.receive_items.edit', $receive_item->id) }}" > {{$receive_item->operation_number }} </a>
                                        @else
                                            {{$receive_item->operation_number }}
                                        @endcan
                                    </td>
                                @endif
                                <td class="">{{__('admin.'.$receive_item->trans_type) }}</td>
                                <td class="">{{__('admin.'.$receive_item->client_type) }}</td>
                                @if($receive_item->type=="receive_item")
                                    <td class="">{{session()->get("locale") == 'en' ? __('admin.from').': '.$receive_item->client->name_en : __('admin.from').': '.$receive_item->client->name_ar }}</td>
                                    <td class="">{{session()->get("locale") == 'en' ? __('admin.to').': '.$receive_item->store->name_en : __('admin.to').': '.$receive_item->store->name_ar }}</td>
                                @else
                                    <td class="">{{session()->get("locale") == 'en' ? __('admin.to').': '.$receive_item->client->name_en : __('admin.to').': '.$receive_item->client->name_ar }}</td>
                                    <td class="">{{session()->get("locale") == 'en' ? __('admin.from').': '.$receive_item->store->name_en : __('admin.from').': '.$receive_item->store->name_ar }}</td>
                                @endif
                                @if($configuration->company_type == 'Ship_cust_clearance')
                                    <td class="">
                                        @if(\Modules\ReceivableAndPayable\Entities\AccBank::where('code',$receive_item->financial_disclosure_code)->first())
                                            {{ session()->get("locale") == 'en' ? \Modules\ReceivableAndPayable\Entities\AccBank::where('code',$receive_item->financial_disclosure_code)->first()->name_en:\Modules\ReceivableAndPayable\Entities\AccBank::where('code',$receive_item->financial_disclosure_code)->first()->name_ar}}
                                        @elseif(\Modules\Hr\Entities\Employee::where('code',$receive_item->financial_disclosure_code)->first())
                                            {{ session()->get("locale") == 'en' ? \Modules\Hr\Entities\Employee::where('code',$receive_item->financial_disclosure_code)->first()->name_en:\Modules\Hr\Entities\Employee::where('code',$receive_item->financial_disclosure_code)->first()->name_ar}}
                                        @endif
                                    </td>
                                @endif
                                <td class="" title="{{$receive_item->note}}">{{Str::limit($receive_item->note,30) }}</td>
                                <td class="">
                                    @if($receive_item->type=="purchase_order")
                                        @if($receive_item->confirm == 0)
                                            {{ __('admin.refuse') }}
                                        @elseif($receive_item->confirm == 1)
                                            {{ __('admin.confirm') }}
                                        @else
                                            {{ __('admin.pending') }}
                                        @endif
                                    @endif
                                </td>    
                                <td>
                                @can('update_receive_item')
                                    <a target="_blank" href="{{route('admin.receive_item.print',$receive_item->id)}}" class="btn btn-success btn-sm"><i class="fa fa-print"></i></a>

                                <a href="{{ route('admin.receive_items.edit', $receive_item->id) }}" class="btn btn-primary btn-sm">
                                        <i class="fa fa-edit"></i>
                                </a>
                                
                                @endcan
                                @php($used_st_trans_head = \Modules\ReceivableAndPayable\Entities\StTransHead::where('used_receive_item', 'like', '%'.$receive_item->id.'%')->first())
                                @can('delete_receive_item')
                                @if(!$used_st_trans_head)
                                    <button type="button" onclick="deleteWithReason(this)" class="btn btn-danger btn-sm" data-form_id="delete_row_form_{{$receive_item->id}}" data-deleted_reason_id="deleted_reason_{{$receive_item->id}}">
                                        <i class="fa fa-trash" ></i>
                                    </button>
                                    @endif
                                    @endcan
                                    
                                    
                                    </td>
                                     @if(!$used_st_trans_head)
                                    <form action="{{ route('admin.receive_items.destroy', $receive_item->id) }}" method="post" id="delete_row_form_{{ $receive_item->id }}" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="deleted_reason" id="deleted_reason_{{ $receive_item->id }}">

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
                url: "{{route('admin.receive_item.delete')}}",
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
                url: "{{route('admin.receive_item.publish_or_unpublish')}}",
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
         // Datepicker
        	$('.fc-datepicker').datepicker({
        		showOtherMonths: true,
        		selectOtherMonths: true,
        // 		 dateFormat: 'dd-mm-yy'
        		 dateFormat: 'yy-mm-dd'
        	}); 
        
    });
</script>

<script>
$('#fromorto').on('change', function () {
    let type = $(this).val();
    let partySelect = $('#party_id');

    partySelect.empty().append('<option></option>');

    if (!type) return;

    $.get("{{ route('admin.get.parties') }}", { party_type: type }, function (response) {
        $.each(response, function (index, item) {
            partySelect.append(
                `<option value="${item.value}">${item.text}</option>`
            );
        });

        partySelect.trigger('change'); // refresh select2
    });
});
</script>



@endsection
