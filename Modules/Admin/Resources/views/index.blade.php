@extends('admin::layouts.admin')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.welcome_to_restaurant_system') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">{{ __('admin.Home') }}</li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.general_statistics') }}</li>
            </ol>
        </div>

    </div>
    <!-- End Page Header -->
    
    
    
    <!-- Row -->
    <div class="row">
        <div class="col-sm-6 col-md-6 col-xl-2">
            <div class="card custom-card">
                <div class="card-body text-center">
                    <div class="icon-service bg-primary-transparent rounded-circle text-primary">
                        <i class="fe fe-shopping-cart"></i>
                    </div>
                    <p class="mb-1 text-muted">{{trans('admin.Total Orders Today')}}</p>
                    <h3 class="mb-0">{{ $total_order }}</h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-6 col-xl-2">
            <div class="card custom-card">
                <div class="card-body text-center">
                    <div class="icon-service bg-info-transparent rounded-circle text-info">
                        <i class="fe fe-truck"></i>
                    </div>
                    <p class="mb-1 text-muted">{{trans('admin.Total Orders In Delivery')}}</p>
                    <h3 class="mb-0">{{ $total_order_in_delivery }}</h3>
                </div>
                
            </div>
        </div>
        <div class="col-sm-6 col-md-6 col-xl-2">
            <div class="card custom-card">
                <div class="card-body text-center">
                    <div class="icon-service bg-success-transparent rounded-circle text-success">
                        <i class="fe fe-users"></i>
                    </div>
                    <p class="mb-1 text-muted">{{trans('admin.Total Users Today')}}</p>
                    <h3 class="mb-0">{{ $newuser_today }}</h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-6 col-xl-2">
            <div class="card custom-card">
                <div class="card-body text-center">
                    <div class="icon-service bg-secondary-transparent rounded-circle text-secondary">
                        <i class="fe fe-trending-up"></i>
                    </div>
                    <p class="mb-1 text-muted">{{trans('admin.Revenue Today')}}</p>
                    <h3 class="mb-0"><span> EGP </span>{{ $revenue_delivered }}</h3>
                </div>
                </div>
            </div>
        <div class="col-sm-6 col-md-6 col-xl-2">
            <div class="card custom-card">
                <div class="card-body text-center">
                    <div class="icon-service bg-info-transparent rounded-circle text-info">
                        <i class="fe fe-dollar-sign"></i>
                    </div>
                    <p class="mb-1 text-muted">{{trans('admin.Expenses Today')}}</p>
                    <h3 class="mb-0"><span> EGP </span>{{ $total_expenses }}</h3>
                </div>
                
            </div>
        </div>
        
        
    </div>
    <!-- End Row -->
    
    
     @can('show_admin_report')
    <!-- Row -->
	    
			<div class="row">
				<div class="col-lg-6 col-md-12">
							<div class="card custom-card">
								<div class="card-body">
									{{--
									<div>
										<h6 class="card-title mb-1">Area Chart1</h6>
										<p class="text-muted  card-sub-title">Below is the basic area chart example.</p>
									</div>
									--}}
									<div class="ht-200 ht-sm-300" id="flotArea11"></div>
								</div>
							</div>
						</div>
				<div class="col-lg-6 col-md-12">
							<div class="card custom-card">
								<div class="card-body">
									{{--
									<div>
										<h6 class="card-title mb-1">Area Chart2</h6>
										<p class="text-muted  card-sub-title">Below is the basic area chart example.</p>
									</div>
									--}}
									<div class="ht-200 ht-sm-300" id="flotArea2"></div>
								</div>
							</div>
						</div>
			</div>
		
					<!-- End Row -->
        <div class="row">
            <div class="col-lg-6">
                <div class="card custom-card overflow-hidden">
                    <div class="card-body">
                        <div>
                            <h6 class="card-title mb-1">{{__('admin.Top 5 Meals Sales')}}</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>{{ trans('admin.Meal') }}</th>
                                        <th>{{ trans('admin.Count') }}</th>
                                        <th>{{ trans('admin.Price') }}</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($Top5meals as $meal)
                                    <tr>
                                        <td>{{ $meal->getMeal->title_en }}</td>
                                        <td>{{ $meal->count_meal }}</td>
                                        <td>{{ $meal->price }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card custom-card overflow-hidden">
                    <div class="card-body">
                        <div>
                            <h6 class="card-title mb-1">{{__('admin.Less 5 Meals Sales')}}</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>{{ trans('admin.Meal') }}</th>
                                        <th>{{ trans('admin.Count') }}</th>
                                        <th>{{ trans('admin.Price') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($less5meals as $meal)
                                    <tr>
                                        <td>{{ $meal->getMeal->title_en }}</td>
                                        <td>{{ $meal->count_meal}}</td>
                                        <td>{{ $meal->price}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body">
                    <div>
                        <h6 class="card-title mb-1">{{__('admin.Branch Analysis')}}</h6>
                    </div>
                    <div class="table-responsive">
                        <table  class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th>{{ trans('admin.Branch Name') }}</th>
                                    <th>{{ trans('admin.Total Order') }}</th>
                                    <th>{{ trans('admin.Revenue') }}</th>
                                    <th>{{ trans('admin.Expenses') }}</th>
                                    <th>{{ trans('admin.Branch Status') }}</th>
                                    
    
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($branches as $branch)
                                <tr>
                                    <td> {{ $branch_analysis[$branch->id]['branch_name'] }}</td>
                                    <td> {{ $branch_analysis[$branch->id]['order_today'] }}</td>
                                    <td> {{ $branch_analysis[$branch->id]['revenue_delivered'] }}</td>
                                    <td> {{ $branch_analysis[$branch->id]['expenses_amount'] }}</td>
                                    <td> {{ $branch_analysis[$branch->id]['branch_status'] }}</td>
                                
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </div>
    <!--End  Row -->
    @endcan
    

    
@endsection

@section('script')
<script>
document.addEventListener("DOMContentLoaded", function () {
    var options = {
        chart: {
            type: 'bar',
            height: 300
        },
        series: [{
            name: 'Orders',
            data: @json($orderCounts)
        }],
        xaxis: {
            categories: @json($days)
        },
        colors: ['#7366ff'],
        dataLabels: {
            enabled: true
        },
        title: {
            text: 'Orders (Last 7 Days)',
            align: 'center'
        }
    };


    // Example: render another chart in flotArea2 if you like
    var options2 = { ...options, chart: { type: 'area', height: 300 }, colors: ['#f73164'] };
    var chart2 = new ApexCharts(document.querySelector("#flotArea2"), options2);
    chart2.render();
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    var options = {
        chart: { type: 'bar', height: 350 },
        series: [
            {
                name: 'إجمالي المبيعات',
                data: [{{ $lastWeekSales }}, {{ $thisWeekSales }}]
            },
            {
                name: 'عدد الطلبات',
                data: [{{ $lastWeekOrders }}, {{ $thisWeekOrders }}]
            }
        ],
        xaxis: {
            categories: ['الأسبوع الماضي', 'الأسبوع الحالي']
        },
        colors: ['#f73164', '#7366ff'],
        dataLabels: { enabled: true },
        title: {
            text: 'مقارنة المبيعات وعدد الطلبات بين الأسبوع الحالي والماضي',
            align: 'center'
        },
        legend: {
            position: 'bottom'
        }
    };


    var options2 = {
        ...options,
        chart: { type: 'area', height: 300 },
        colors: ['#f73164', '#7366ff']
    };
    var chart2 = new ApexCharts(document.querySelector("#flotArea11"), options2);
    chart2.render();
});
</script>


@endsection
