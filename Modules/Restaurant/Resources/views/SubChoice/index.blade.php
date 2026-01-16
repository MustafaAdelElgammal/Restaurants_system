@extends('admin::layouts.admin')
<title>{{ __('admin.SubChoice') }} </title>

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.SubChoice') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ __('admin.SubChoice') }}</li>
        </ol>
    </div>
    <div class="btn btn-list">
        @can('SubChoice_edit')
        <button class="btn ripple btn-info publishOrUnpublish" data-model="SubChoice"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
        @endcan
        {{--<a class="btn ripple btn-danger" href="#" id="deleteallselected"><i class="fe fe-trash"></i>{{__('admin.Delete_All')}}</a>--}}
        @can('SubChoice_create')
        <a class="btn ripple btn-primary" href="{{route('SubChoice.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.SubChoice')}}</a>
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
                                <th>{{__('admin.price')}}</th>
                                <th>{{__('admin.Choice')}}</th>
                                <th>{{__('admin.Status')}}</th>
                                <th>{{__('admin.Edit')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($SubChoices as $choice)
                             <tr id="row{{$choice->id}}">
                                <td><input type="checkbox" name="ids" class="checkboxclass" value="{{$choice->id}}"></td>
                                <td>{{ $choice->id }}</td>
                                <td>{{$choice->title_ar}}</td>
                                <td>{{$choice->title_en}}</td>
                                <td>{{$choice->price}}</td>
                                <td>{{$choice->getChoice->title_en}}</td>
                                <td>{{ ($choice->status == 1)?__('admin.published'):__('admin.unpublished') }}</td>
                                <td>
                                    @can('SubChoice_edit')
                                    <a href="{{ route('SubChoice.edit', $choice->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                    @endcan
                                    @can('SubChoice_delete')
                                    <a href="javascript:void(0);" onclick='Delete("delete-branch-{{ $choice->id }}")' class="btn btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                    @endcan
                                </td>
                                @can('SubChoice_delete')
                                <form action="{{ route('SubChoice.destroy', $choice->id) }}" method="post" id="delete-branch-{{ $choice->id }}" class="d-none">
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
