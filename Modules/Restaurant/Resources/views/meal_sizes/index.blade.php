@extends('admin::layouts.admin')
<title>{{ __('admin.meal_sizes') }}</title>

@section('style')


@endsection
@section('content')

<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }} / {{ __('admin.meal_sizes') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('meals.index') }}">{{ __('admin.meals') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</li>
            <li class="breadcrumb-item active" aria-current="page">{{__('admin.meal_sizes')}}</li>
        </ol>
    </div>
    <div class="btn btn-list">
        @can('meal_sizes_create')
        <a class="btn ripple btn-primary" href="{{route('meal_sizes.create',['meal_id' => $meal->id])}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.meal_sizes')}}</a>
        @endcan
    </div>
</div>
<!-- Row -->
<div class="row">
    <div class="col-lg-12 col-md-12">
        <div class="card custom-card">
            <div class="card-body">
                <div>
                    <h6 class="card-title mb-1">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }} / {{__('admin.meal_sizes')}}</h6>
                </div>
                <div class="table-responsive">
                    <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{__('admin.sizes')}} </th>
                                <th>{{__('admin.price')}} </th>
                                <th>{{__('admin.order_by')}} </th>
                                <th>{{__('admin.Status')}}</th>
                                <th>{{__('admin.Edit')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($meal_sizes as $meal_size)
                             <tr id="row{{$meal_size->id}}">
                                <td>{{ $meal_size->id }}</td>
                                <td>{{($meal_size->getSize)?((App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar):''}}</td>
                                <td>{{ $meal_size->price }}</td>
                                <td>{{ $meal_size->order_by }}</td>
                                <td>{{ ($meal_size->status == 1)?__('admin.published'):__('admin.unpublished') }}</td>
                                <td>
                                    @can('meal_sizes_edit')
                                    <a href="{{ route('meal_sizes.edit', $meal_size->id) }}?meal_id={{$meal->id}}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                    @endcan
                                    @can('meal_sizes_delete')
                                    <a href="javascript:void(0);" onclick='Delete("delete-branch-{{ $meal_size->id }}")' class="btn btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                    @endcan
                                </td>
                                @can('meal_sizes_delete')
                                <form action="{{ route('meal_sizes.destroy', $meal_size->id) }}" method="post" id="delete-branch-{{ $meal_size->id }}" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                @endcan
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
<script>

</script>
@endsection
