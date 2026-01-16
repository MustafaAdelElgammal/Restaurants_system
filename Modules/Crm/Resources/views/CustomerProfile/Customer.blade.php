@extends('admin::layouts.admin')
<title>{{trans('admin.Customer_Profile')}} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.Customer_Profile') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.users') }}</li>
            </ol>
        </div>
       
    </div>
    <div class="row">
						<div class="col-lg-12">
							<div class="card custom-card">
								<div class="card-body">
									
									<div aria-multiselectable="true" class="accordion" id="accordion" role="tablist">
										<div class="card">
											<div class="card-header" id="headingOne" role="tab">
												<a aria-controls="collapseOne" aria-expanded="true" data-toggle="collapse" href="#collapseOne"> {{trans('admin.Personal Information')}}</a>
											</div>
											<div aria-labelledby="headingOne" class="collapse show" data-parent="#accordion" id="collapseOne" role="tabpanel">
												<div class="card-body">
												    <div class="row">
                                                        <div class="col-md-6">
                                                            <label>{{trans('admin.id')}}</label>
                                                            <p>{{$user->id}}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label>{{trans('admin.name')}}</label>
                                                            <p>{{$user->name}}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label>{{trans('admin.mobile')}}</label>
                                                            <p>{{$user->mobile}}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label>{{trans('admin.email')}}</label>
                                                            <p>{{$user->email}}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label>{{trans('admin.balance')}}</label>
                                                            <p>{{$user->balance}}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label>{{trans('admin.device_type')}}</label>
                                                            <p>{{$user->device_type}}</p>
                                                        </div>
                                                    </div>

												</div>
											</div>
										</div>
										<div class="card">
											<div class="card-header" id="headingTwo" role="tab">
												<a aria-controls="collapseTwo" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapseTwo">{{trans('admin.Numbers')}}</a>
											</div>
											<div aria-labelledby="headingTwo" class="collapse" data-parent="#accordion" id="collapseTwo" role="tabpanel">
												<div class="card-body">
												    <div class="table-responsive">
                                                        <table  class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                                            <thead>
                                                            <th>{{__('admin.delivery_count')}}</th>
                                                            <th>{{__('admin.dine_in_count')}}</th>
                                                            <th>{{__('admin.pickup_count')}}</th>
                                                            <th>{{__('admin.total_orders')}}</th>
                                                            <th>{{__('admin.total_price')}}</th>
                                                             @if($orders && count($orders) > 0)
                                                            <th>{{__('admin.last_order_date')}}</th>
                                                            @endif
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>{{ $delivery_count }}</td>
                                                                    <td>{{ $dine_in_count }}</td>
                                                                    <td>{{ $pickup_count }}</td>
                                                                    <td>{{ $total_orders }}</td>
                                                                    <td>{{ $total_price }}</td>
                                                                    @if($orders && count($orders) > 0)
                                                                    <td>{{ $orders[0]->created_at }}</td>
                                                                    @endif
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
												</div>
											</div>
										</div>
										<div class="card">
											<div class="card-header" id="headingThree" role="tab">
												<a aria-controls="collapseThree" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapseThree">{{trans('admin.Sms')}}</a>
											</div>
											<div aria-labelledby="headingThree" class="collapse" data-parent="#accordion" id="collapseThree" role="tabpanel">
												<div class="card-body">
												    <div class="table-responsive">
                                                        <table  class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                                            <thead>
                                                            <th>{{__('admin.id')}}</th>
                                                            <th>{{__('admin.text')}}</th>
                                                            <th>{{__('admin.created_at')}}</th>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($SendingSms as $Sms)
                                                                <tr>
                                                                    <td>{{ $Sms -> id }}</td>
                                                                    <td>{{ $Sms -> text }}</td>
                                                                    <td>{{ $Sms -> created_at }}</td>
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
												</div>
											</div><!-- collapse -->
										</div>
										<div class="card">
											<div class="card-header" id="headingFour" role="tab">
												<a aria-controls="collapseFour" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapseFour">{{trans('admin.Notifications')}}</a>
											</div>
											<div aria-labelledby="headingFour" class="collapse" data-parent="#accordion" id="collapseFour" role="tabpanel">
												<div class="card-body">
												    <div class="table-responsive">
                                                        <table  class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                                            <thead>
                                                            <th>{{__('admin.id')}}</th>
                                                            <th>{{__('admin.title')}}</th>
                                                            <th>{{__('admin.text')}}</th>
                                                            <th>{{__('admin.created_at')}}</th>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($SendingNotifications as $SendingNotification)
                                                                <tr>
                                                                    <td>{{ $SendingNotification -> id }}</td>
                                                                    <td>{{ $SendingNotification -> title }}</td>
                                                                    <td>{{ $SendingNotification -> text }}</td>
                                                                    <td>{{ $SendingNotification -> created_at }}</td>
                                                                    
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
												</div>
											</div><!-- collapse -->
										</div>
										<div class="card">
											<div class="card-header" id="headingFive" role="tab">
												<a aria-controls="collapseFive" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapseFive">{{trans('admin.Form')}}</a>
											</div>
											<div aria-labelledby="headingFive" class="collapse" data-parent="#accordion" id="collapseFive" role="tabpanel">
												<div class="card-body">
												    <div class="table-responsive">
                                                        <table  class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                                            <thead>
                                                            <th>{{__('admin.id')}}</th>
                                                            <th>{{__('admin.branch')}}</th>
                                                            <th>{{__('admin.order_id')}}</th>
                                                            <th>{{__('admin.visit_time')}}</th>
                                                            <th>{{__('admin.visit_date')}}</th>
                                                            <th>{{__('admin.created_at')}}</th>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($FormUsers as $FormUser)
                                                                <tr>
                                                                    <td>{{ $FormUser -> id }}</td>
                                                                    <td>{{ $FormUser -> getBranch->title_en }}</td>
                                                                    <td>{{ $FormUser -> order_id }}</td>
                                                                    <td>{{ $FormUser -> visit_time }}</td>
                                                                    <td>{{ $FormUser -> visit_date }}</td>
                                                                    <td>{{ $FormUser -> created_at }}</td>
                                                                    
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
												</div>
											</div><!-- collapse -->
										</div>
										<div class="card">
											<div class="card-header" id="headingsix" role="tab">
												<a aria-controls="collapsesix" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapsesix"> {{trans('admin.Orders')}}</a>
											</div>
											<div aria-labelledby="headingsix" class="collapse" data-parent="#accordion" id="collapsesix" role="tabpanel">
												<div class="card-body">
												    <div class="table-responsive">
                                                          <h1>{{trans('admin.current orders')}}</h1>
                                                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                                            <thead>
                                                            <th>{{__('admin.id')}}</th>
                                                            <th>{{__('admin.branch')}}</th>
                                                            <th>{{__('admin.Status')}}</th>
                                                            <th>{{__('admin.created_at')}}</th>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($orders as $order)
                                                                <tr>
                                                                    <td>{{ $order -> id }}</td>
                                                                    <td>{{ $order -> getBranch->title_en }}</td>
                                                                    <td> {{ __('home.'.\Modules\Restaurant\Entities\Order::$status[$order->status]) }}</td>
                                                                  
                                                                    <td>{{ $order -> created_at }}</td>
                                                                    
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                      <div class="table-responsive">
                                                        <h1>{{trans('admin.previous orders')}}</h1>
                            
                                                        <table id="exportexample1" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                                            <thead>
                                                            <th>{{__('admin.id')}}</th>
                                                            <th>{{__('admin.branch')}}</th>
                                                            <th>{{__('admin.Status')}}</th>
                                                            <th>{{__('admin.created_at')}}</th>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($orders_history as $order)
                                                                <tr>
                                                                    <td>{{ $order -> id }}</td>
                                                                    <td>{{ $order -> getBranch->title_en }}</td>
                                                                    <td> {{ __('home.'.\Modules\Restaurant\Entities\Order::$status[$order->status]) }}</td>
                                                                  
                                                                    <td>{{ $order -> created_at }}</td>
                                                                    
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
												</div>
											</div><!-- collapse -->
										</div>
										<div class="card">
											<div class="card-header" id="headingseven" role="tab">
												<a aria-controls="collapseseven" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapseseven"> {{trans('admin.Wallet')}}</a>
											</div>
											<div aria-labelledby="headingseven" class="collapse" data-parent="#accordion" id="collapseseven" role="tabpanel">
												<div class="card-body">
                                                    <div class="table-responsive">
                                                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                                            <thead>
                                                            <th>{{__('admin.balance')}}</th>
                                                            <th>{{__('admin.point')}}</th>
                                                            <th>{{__('admin.Status')}}</th>
                                                            <th>{{__('admin.created_at')}}</th>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($WalletTransactions as $Wallet)
                                                                <tr>
                                                                    <td>{{ $Wallet -> balance }}</td>
                                                                    <td>{{ $Wallet -> points }}</td>
                                                                    <td>{{ $Wallet -> status }}</td>
                                                                    <td>{{ $Wallet -> created_at }}</td>
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>												
                                                </div>
											</div><!-- collapse -->
										</div>
									</div><!-- accordion -->
								</div>
							</div>
						</div>
					</div>
@endsection