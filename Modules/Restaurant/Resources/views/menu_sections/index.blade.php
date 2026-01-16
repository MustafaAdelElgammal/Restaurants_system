@extends('admin::layouts.admin')
<title>{{ __('admin.menus') }}</title>

@section('content')
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.menus') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ __('admin.menus') }}</li>
        </ol>
    </div>
    <div class="btn btn-list">
        @can('menu_sections_edit')
        <button class="btn ripple btn-info publishOrUnpublish" data-model="menu_sections"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
        @endcan
        {{--<a class="btn ripple btn-danger" href="#" id="deleteallselected"><i class="fe fe-trash"></i>{{__('admin.Delete_All')}}</a>--}}
        @can('menu_sections_create')
        <a class="btn ripple btn-primary" href="{{route('menu_sections.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.menus')}}</a>
        @endcan
    </div>
</div>
    <!-- Row -->
<div class="row">
    <div class="col-lg-12">
        <div class="card custom-card overflow-hidden">
            <div class="card-body">
                
                <div class="table-responsive">
                    <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                        <thead>
                            <tr>
                                {{--<th><input type="checkbox" id="checkall"></th>--}}
                                <th>#</th>
                                <th>{{__('admin.Title_Ar')}} </th>
                                <th>{{__('admin.Title_En')}} </th>
                                <th>{{__('admin.order')}} </th>
                                <th>{{__('admin.show_home')}} </th>
                                <th>{{__('admin.Status')}}</th>
                                <th>{{__('admin.Edit')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menu_sections as $menu_section)
                             <tr id="row{{$menu_section->id}}">
                                {{--<td><input type="checkbox" name="ids" class="checkboxclass" value="{{$menu_section->id}}"></td>--}}
                                <td>{{ $menu_section->id }}</td>
                                <td>{{$menu_section->title_ar}}</td>
                                <td>{{$menu_section->title_en}}</td>
                                <td>{{ $menu_section->order_by }}</td>
                                <td>{{ ($menu_section->show_home == 1)?__('admin.yes'):__('admin.no') }}</td>
                                <td>{{ ($menu_section->status == 1)?__('admin.published'):__('admin.unpublished') }}</td>
                                <td>
                                    @can('menu_sections_edit')
                                    <a href="{{ route('menu_sections.edit', $menu_section->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                    @endcan
                                    @can('menu_sections_delete')
                                    <a href="javascript:void(0);" onclick='Delete("delete-branch-{{ $menu_section->id }}")' class="btn btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                    @endcan
                                </td>
                                @can('menu_sections_delete')
                                <form action="{{ route('menu_sections.destroy', $menu_section->id) }}" method="post" id="delete-branch-{{ $menu_section->id }}" class="d-none">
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
