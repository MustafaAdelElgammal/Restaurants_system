@extends('layouts.dashboard')
@section('content')
@section('style')
<!---DataTables css-->
<link href="{{asset('public/backend/assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{asset('public/backend/assets/plugins/datatable/responsivebootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{asset('public/backend/assets/plugins/datatable/fileexport/buttons.bootstrap4.min.css')}}" rel="stylesheet" />



@endsection
<!-- Page Header -->
<div class="page-header">
        
    
    <div class="btn btn-list">
      @can('update_st_trans_head')
        @if(request()->input('trans_transaction') == 'no')
        <a class="btn ripple btn-info" href="#" id ="make_transaction"><i class="fe fe-eye"></i>{{__('admin.make_transaction')}}</a>
        @endif
        @endcan
      @can('delete_st_trans_head')
      @if(request()->input('trans_transaction') == 'yes')
        <a class="btn ripple btn-danger" href="#" id ="deleteallselected"><i class="fe fe-trash"></i>{{__('admin.deleteallselected')}}</a>
    @endif        
        @endcan
   

    </div>
</div>
<!-- End Page Header -->

				
<!-- Row -->
<div class="row">
    <div class="col-lg-12">
        <div class="card custom-card overflow-hidden">
            <div class="card-body">
                <div>
                    <h6 class="card-title mb-1">{{__('admin.StTransHead')}}</h6>
                     <form action="{{ route('admin.trans_transaction') }}" method="get">
                        <div class="row">
                              <div class="col-3">
                                        <div class="form-group">
                                        <label for="invoice_type">{{__('admin.invoice_type')}}: </label>
                                        <!--<p class="mg-b-10">{{__('admin.invoice_type')}}: </p>-->
                                        <select name="invoice_type" id="invoice_type" class="form-control select2">
                                            <option>---</option>
                                            <option value="sales" {{ old('invoice_type',request()->input('invoice_type')) == 'sales' ? 'selected' : '' }}>{{__('admin.sales')}}</option>
                                            <option value="purchases" {{ old('invoice_type',request()->input('invoice_type')) == 'purchases' ? 'selected' : '' }}>{{__('admin.purchases')}}</option>
                                          
                                           </select>
                                        @error('invoice_type')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>   
                                    </div> 
                            <div class="col-3">
                                <div class="form-group">
                                    <label for="trans_type">{{__('admin.trans_type')}}: </label>
                                    <!--<p class="mg-b-10">{{__('admin.trans_type')}}: </p>-->
                                    <select name="trans_type" id="trans_type" class="form-control select2" >
                                        <option></option>
                                        <option value="invoice" {{ old('trans_type',request()->input('trans_type')) == 'invoice' ? 'selected' : '' }}>{{__('admin.invoice')}}</option>
                                        <option value="return_invoice" {{ old('trans_type',request()->input('trans_type')) == 'return_invoice' ? 'selected' : '' }}>{{__('admin.return_invoice')}}</option>
                                        <option value="cash" {{ old('trans_type',request()->input('trans_type')) =='cash' ? 'selected' : '' }}>{{__('admin.cash')}}</option>
                                        <option value="receive_check" {{ old('trans_type',request()->input('trans_type')) == 'receive_check' ? 'selected' : ''  }}>{{__('admin.receive_check')}}</option>
                                        <option value="payment_check" {{ old('trans_type',request()->input('trans_type')) == 'payment_check' ? 'selected' : ''  }}>{{__('admin.payment_check')}}</option>
                                        <option value="payment" {{ old('trans_type',request()->input('trans_type')) =='payment' ? 'selected' : '' }} >{{__('admin.payment')}}</option>
                                        <option value="debit_note" {{ old('trans_type',request()->input('trans_type')) =='debit_note' ? 'selected' : '' }} >{{__('admin.debit_note')}}</option>
                                        <option value="credit_note" {{ old('trans_type',request()->input('trans_type')) =='credit_note' ? 'selected' : '' }} >{{__('admin.credit_note')}}</option>
                                        
                                    </select>
                                </div>   
                            </div>   
                            <div class="col-3">
                                <div class="form-group">
                                    <label for="client_type">{{__('admin.client_type')}}: </label>
                                    <!--<p class="mg-b-10">{{__('admin.trans_type')}}: </p>-->
                                    <select name="client_type" id="client_type" class="form-control select2" >
                                        <option></option>
                                        <option value="client" {{ old('client_type',request()->input('client_type')) == 'client' ? 'selected' : '' }}>{{__('admin.client')}}</option>
                                        <option value="vendor" {{ old('client_type',request()->input('client_type')) == 'vendor' ? 'selected' : '' }}>{{__('admin.vendor')}}</option>
                                        <option value="other" {{ old('client_type',request()->input('client_type')) == 'other' ? 'selected' : '' }}>{{__('admin.other')}}</option>
                                        <option value="employee" {{ old('client_type',request()->input('client_type')) == 'employee' ? 'selected' : '' }}>{{__('admin.employee')}}</option>
                                        <option value="bank" {{ old('client_type',request()->input('client_type')) == 'bank' ? 'selected' : '' }}>{{__('admin.bank')}}</option>
                                        
                                    </select>
                                </div>  
                            </div> 
                            <div class="col-3">
                                <div class="form-group">
                                    <label for="trans_transaction">{{__('admin.trans_transaction')}}: </label>
                                    <select name="trans_transaction" id="trans_transaction" class="form-control select2">
                                        <option value="no" {{ old('trans_transaction',request()->input('trans_transaction')) == 'no' ? 'selected' : '' }}>{{__('admin.integrate')}}</option>
                                        <option value="yes" {{ old('trans_transaction',request()->input('trans_transaction')) == 'yes' ? 'selected' : '' }}>{{__('admin.Non-integrate')}}</option>
                                    </select>
                                </div>  
                            </div> 
                             <div class="col-lg-5">
                        <div class="mg-b-20">
                            <label for="date_from">{{__('admin.date_from')}}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fe fe-calendar lh--9 op-6"></i>
                                    </div>
                                </div>
                                <input  id="date_from" name="date_from" value="{{ old('date_from', request()->input('date_from') )}}" class="form-control fc-datepicker " placeholder="MM/DD/YYYY" type="text" >
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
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
                                    <br>
                                    <button type="submit" name="submit" class="btn ripple btn-info">{{__('admin.Search')}}</button>
                                </div>
                            </div>
                        </div>
                </form>

                </div>
                
                
                <div class="table-responsive">
                    <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                        <thead>
                            <tr>
                             <th><input type="checkbox" id="checkall"></th>
                                <th>{{__('admin.date')}} </th>
                                <th>{{__('admin.trans_type')}} </th>
                                <th>{{__('admin.invoice number')}} </th>
                                <th>{{__('admin.client_type')}} </th>
                                <th>{{__('admin.client')}} </th>
                                <th>{{__('admin.total_invoice')}} </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($st_trans_heads as $st_trans_head)
                           
                             <tr id="row{{$st_trans_head->id}}">
                                <td>
                                    <input type="checkbox" name="ids" class="checkboxclass" value="{{$st_trans_head->id .'-'.$st_trans_head->trans_type }}">
                                </td>
                                <td class="">{{$st_trans_head->date }}</td>
                                <td class="">{{__('admin.'.$st_trans_head->trans_type) }}</td>
                                <td class="">{{$st_trans_head->invoice_number }}</td>
                                <td class="">{{__('admin.'.$st_trans_head->client_type) }}</td>
                                <td class="">{{session()->get("locale") == 'en' ? $st_trans_head->client->name_en : $st_trans_head->client->name_ar }}</td>
                                <td class="text-right">{{number_format($st_trans_head->total_invoice,2,'.',',')}}</td>
                                

                            </tr>

                            @endforeach
                            @foreach($st_monetary_movements as $st_monetary_movement)
                           
                             <tr id="row{{$st_monetary_movement->id}}">
                                <td>
                                    <input type="checkbox" name="ids" class="checkboxclass" value="{{$st_monetary_movement->id .'-'.$st_monetary_movement->trans_type }}">
                                </td>
                                <td class="">{{$st_monetary_movement->date }}</td>
                                <td class="">{{__('admin.'.$st_monetary_movement->trans_type) }}</td>
                                <td class="">{{$st_monetary_movement->invoice_number }}</td>
                                <td class="">{{__('admin.'.$st_monetary_movement->client_type) }}</td>
                                <td class="">{{session()->get("locale") == 'en' ? $st_monetary_movement->first_able->name_en : $st_monetary_movement->first_able->name_ar }}</td>
                               
                                <td class="text-right">{{number_format($st_monetary_movement->total_invoice,2,'.',',')}}</td>
                                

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
                url: "{{route('admin.st_trans_head.transaction_head.delete')}}",
                type: "DELETE",
                data: {
                    _token: $("meta[name=csrf-token]").attr("content"),
                    ids: allids,
                },
                success: function(response){
                    window.location.reload();
                    // $.each(allids,function(key,val){
                    //     $("#row"+val).remove();
                    // });
                }
            });
        	}
        );
            
        });
             $("#make_transaction").click(function(e){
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
                url: "{{route('admin.make_transaction')}}",
                type: "post",
                data: {
                    _token: $("meta[name=csrf-token]").attr("content"),
                    ids: allids,
                },
                success: function(response){
                     Swal.fire({
		        title: response.j_entry,
		        type: 'success',
		        closeOnConfirm: false
		            });
                    // $.each(allids,function(key,val){
                    //     $("#row"+val).children('td.status').text(response.array[val]);
                    // });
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


@endsection
