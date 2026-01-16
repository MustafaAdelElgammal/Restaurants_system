@extends('admin::layouts.admin')
@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.admin_profile') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.admin_profile') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
            
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title-wrap bar-warning">
                        <h4 class="card-title">{{ trans('admin.admin_profile') }}</h4>
                    </div>
                </div>
            </div>
        </div>    
        <div class="col-sm-6">
            <div class="card">
                <div class="card-body">
                    <div class="card-block">
                            {!! Form::open(['url' => route('admin_profile_update'),'files'=>'true']) !!}

                        <div class="form-group">
                            <label for="name">{{ trans('admin.name') }}</label>
                            <input id="name" type="text" class="form-control" placeholder="{{ trans('admin.name') }}" value="{{ Auth::guard('admin')->user() -> name }}" name="name" required >
                        
                            @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">{{ trans('admin.email') }}</label>
                            <input id="email" type="email" class="form-control" placeholder="{{ trans('admin.email') }}" value="{{ Auth::guard('admin')->user() -> email }}" name="email" required >
                            @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>{{ trans('admin.phone') }}</label>
                            <input type="text" pattern="[0-9]*" class="form-control" value="{{ Auth::guard('admin')->user()->phone }}" placeholder="{{ trans('admin.phone') }}" name="phone" required>
                            @error('phone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="btns-bottom">
                            <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('admin.save_changes')}}</button>
                            <hr/>
                        </div>

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
                    
                        
        </div>
        <div class="col-sm-6">
            <div class="card">
                <div class="card-body">
                    <div class="card-block">
                    
                        
                        {!! Form::open(['url' => route('admin_change_password'),'files'=>'true']) !!}
                        
                        <div class="form-group">
                            <label for="current_password">{{ trans('admin.current_password') }}</label>
                            <input id="current_password" type="password" class="form-control" placeholder="{{ trans('admin.current_password') }}" name="current_password">
                            @error('current_password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="password">{{ trans('admin.password') }}</label>
                            <input id="password" type="password" class="form-control" placeholder="{{ trans('admin.password') }}" name="password">
                            @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="btns-bottom">
                            <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('admin.save_changes')}}</button>
                        </div>

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="card custom-card">
                <div class="card-body">
                    <div>
                        <h6 class="card-title mb-1">Striped Rows</h6>
                        <p class="text-muted card-sub-title">Add zebra-striping to any table row.</p>
                    </div>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                      {{trans('admin.Add Transfer Request')}}
                    </button>
                    
                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">{{trans('admin.Transfer Request')}}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                            <form action="{{route('admin_financial_transfer')}}" method="POST">
                                @csrf
                          <div class="modal-body">
                                <div class="row">
                                    <div class="form-group select-group">
                                        <label>{{ trans('home.FinancialBoxs') }}</label>
                                        <select class="form-control select2" name="to_financal_box_id" id="to_financal_box_id" required>
                                            <option></option>
                                            @foreach($FinancialBoxs as $FinancialBox)
                                                <option value="{{ $FinancialBox->id }}">{{ $FinancialBox->admin_name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="form-group">
                                            <label>{{ trans('home.amount') }}</label>
                                            <input type="number" name="amount">
                                        </div>
                                    </div>
                                    
                                   
                                </div>
                                
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">{{trans('admin.Close')}}</button>
                            <button type="submit" class="btn btn-primary">{{trans('admin.submit')}}</button>
                          </div>
                            </form>
                        </div>
                      </div>
                    </div>
                    <div class="table-responsive">
                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                            <thead>
                            <tr>
                                <th><input type="checkbox" id="checkAll"/></th>
                                <th>{{trans('admin.id')}}</th>
                                <th>{{ trans('admin.Admin') }}</th>
                                <th>{{ trans('admin.Admin Balance') }}</th>
                                <th>{{ trans('admin.To Admin') }}</th>
                                <th>{{ trans('admin.To Admin Balance') }}</th>
                                <th>{{ trans('admin.Amount') }}</th>
                                <th>{{ trans('admin.Status') }}</th>
                                <th>{{ trans('admin.Edit') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($FinancialTransfers as $FinancialTransfer)
                                <tr id="{{$FinancialTransfer->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$FinancialTransfer->id}}"/></td>
                                    <td> {{ $FinancialTransfer->id }}</td>
                                    <td> {{ $FinancialTransfer->Admin->name ?? '' }}</td>
                                    <td>{{ $FinancialTransfer->FinancialBox->balance ?? ''}}</td>
                                    <td>{{ $FinancialTransfer->ToAdmin->name  ?? ''}}</td>
                                    <td>{{ $FinancialTransfer->ToFinancialBox->balance ?? ''}}</td>
                                    <td>{{ $FinancialTransfer->amount}}</td>
                                    <td> 
                                            {{ $FinancialTransfer->status }}
                                    </td> 
                                    <td>
                                        @if($FinancialTransfer->status == 'Pending')
                                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1">
                                            {{ $FinancialTransfer->status }}
                                        </button>
                                        @else
                                         Edit
                                        @endif
                                    </td>
                                        
                                        <!-- Modal -->
                                        <div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                          <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">{{Trans('admin.Update Status')}}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>
                                              <form action="{{route('admin_update_transfer',$FinancialTransfer->id)}}" method="POST">
                                                    @csrf
                                              <div class="modal-body">
                                                    <div class="row">
                                                        <div class="form-group select-group">
                                                            <label>{{ trans('home.FinancialBoxs') }}</label>
                                                            <select class="form-control select2" name="status" id="status" required>
                                                                <option></option>
                                                                    <option value="Accept">{{Trans('admin.Accept')}}</option>
                                                                    <option value="Refuse">{{Trans('admin.Refuse')}}</option>
                                                            </select>
                                                            
                                                        </div>
                                                        
                                                       
                                                    </div>
                                                    
                                              </div>
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{trans('admin.Close')}}</button>
                                                <button type="submit" class="btn btn-primary">{{trans('admin.submit')}}</button>
                                              </div>
                                                </form>
                                              
                                            </div>
                                          </div>
                                        </div>
                               
                                   
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $('#roles').select2({
            'placeholder': 'إختر القاعدة ',
        });
        $('#lang').select2({
            'placeholder': 'أختار اللغة',
        });

        $('#active').select2({
            'placeholder': '{{ trans('admin.active') }}',
        });
    </script>
@endsection
