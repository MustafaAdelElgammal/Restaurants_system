@extends('admin::layouts.admin')
<title>{{ __('admin.meals') }} </title>

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.meals') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ __('admin.meals') }}</li>
        </ol>
    </div>
    <div class="btn btn-list">
        @can('meals_edit')
        <button class="btn ripple btn-info publishOrUnpublish" data-model="meals"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
        @endcan
        {{--<a class="btn ripple btn-danger" href="#" id="deleteallselected"><i class="fe fe-trash"></i>{{__('admin.Delete_All')}}</a>--}}
        @can('meals_create')
        <a class="btn ripple btn-primary" href="{{route('meals.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.meals')}}</a>
        @endcan
    </div>
</div>
<!-- End Page Header -->
<!-- Row -->
<div class="row">
    <div class="col-lg-12">
        <div class="card custom-card overflow-hidden">
            <div class="card-body">
                
                <div class="table-responsive">
                    <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="checkall"></th>
                                <th>#</th>
                                <th>{{__('admin.Title_Ar')}} </th>
                                <th>{{__('admin.Title_En')}} </th>
                                <th>{{__('admin.menu')}} </th>
                                <th>{{__('admin.has_sizes')}} </th>
                                <th>{{__('admin.show_home')}} </th>
                                <th>{{__('admin.order_by')}} </th>
                                <th>{{__('admin.Status')}}</th>
                                <th>{{__('admin.Edit')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($meals as $meal)
                             <tr id="row{{$meal->id}}">
                                <td><input type="checkbox" name="ids" class="checkboxclass" value="{{$meal->id}}"></td>
                                <td>{{ $meal->id }}</td>
                                <td>{{$meal->title_ar}}</td>
                                <td>{{$meal->title_en}}</td>
                                <td>{{ ($meal->menu_section)?((App::getLocale() == 'en')?$meal->menu_section->title_en:$meal->menu_section->title_ar):''}}</td>
                                <td>{{ ($meal->has_sizes == 1)?__('admin.yes'):__('admin.no') }}</td>
                                <td>{{ ($meal->show_home == 1)?__('admin.yes'):__('admin.no') }}</td>
                                <td>{{ $meal->order_by }}</td>
                                <td>{{ ($meal->status == 1)?__('admin.published'):__('admin.unpublished') }}</td>
                                <td>
                                    @can('meal_sizes_show')
                                        @if($meal->has_sizes == 1)
                                        <a href="{{ route('meal_sizes.index', ['meal_id' => $meal->id]) }}" class="btn btn-info"> <i class="fa fa-shapes"></i></a>
                                        @endif
                                    @endcan
                                    @can('meals_edit')
                                    <a href="{{ route('meals.edit', $meal->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                    @endcan
                                    @can('meals_delete')
                                    <a href="javascript:void(0);" onclick='Delete("delete-branch-{{ $meal->id }}")' class="btn btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                    @endcan
                                </td>
                                @can('meals_delete')
                                <form action="{{ route('meals.destroy', $meal->id) }}" method="post" id="delete-branch-{{ $meal->id }}" class="d-none">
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

@endsection
