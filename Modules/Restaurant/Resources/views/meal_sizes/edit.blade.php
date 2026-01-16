@extends('admin::layouts.admin')
<title>{{ __('admin.meal_sizes') }} / {{ __('admin.edit_item') }}</title>

@section('style')


@endsection
@section('content')

<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }} / {{ __('admin.edit') }} {{ __('admin.meal_sizes') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('meals.index') }}">{{ __('admin.meals') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</li>
            <li class="breadcrumb-item"><a href="{{ route('meal_sizes.index',['meal_id' => $meal->id]) }}">{{ __('admin.meal_sizes') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{__('admin.edit')}}</li>
        </ol>
    </div>
    
</div>
<!-- Row -->
<div class="row">
    <div class="col-lg-12 col-md-12">
        <div class="card custom-card">
            <div class="card-body">
                <div>
                    <h6 class="card-title mb-1">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }} / {{ __('admin.edit') }} {{__('admin.meal_sizes')}}</h6>
                </div>
                
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card-body">

                            {!! Form::open(['method'=>'PATCH','url' => route('meal_sizes.update',$meal_size->id),'files' => true]) !!}
                                <input type="hidden" value="{{ $meal->id }}" name="meal_id" />
                                
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>{{__('admin.sizes')}}: <span class="tx-danger">*</span></label>
                                        <select name="size_id" class="form-control select2">
                                            <option></option>
                                            @foreach($sizes as $size)
                                            <option value="{{ $size->id }}" {{ ($size->id == $meal_size->size_id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$size->title_en:$size->title_ar }}</option>
                                            @endforeach
                                        </select>
                                        @error('size_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>{{ trans('admin.price') }}: <span class="tx-danger">*</span></label>
                                        <input type="number" value="{{$meal_size->price}}" min="0" step="0.1" name="price" placeholder="{{ trans('admin.price') }}" class="form-control">
                                        @error('price')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="order_by">{{ trans('admin.order_by') }}: <span class="tx-danger">*</span></label>
                                        <input type="number" min="1" step="1" value="{{ $meal_size->order_by }}" name="order_by" placeholder="{{ trans('admin.order_by') }}" required class="form-control">
                                        @error('order_by')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="form-group  col-6">
                                        <label for="status">{{__('admin.Status')}}: <span class="tx-danger">*</span></label>
                                        <select name="status" class="form-control select2" required>
                                            <option value="1" {{ $meal_size->status == 1 ? 'selected' : null }}>Active</option>
                                            <option value="0" {{ $meal_size->status == 0 ? 'selected' : null }}>Inactive</option>
                                        </select>
                                        @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                
                                @if($branches != null && count($branches) > 1)
                                <div class="row" >
                                    <div class="form-group col-md-12">
                                        <hr/>
                                        <h3>{{ __('admin.meal_prices_in_branches') }}</h3>
                                    </div>
                                    @foreach($branches as $branch)
                                    <input type="hidden" value="{{ $branch->id }}" name="branches_ids[]"/>
                                    <div class="form-group col-md-4">
                                        <label for="branch_price{{ $branch->id }}">{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</label>
                                        <input type="number" min="0" step="0.1" value="{{ (isset($meal_prices[$branch->id]))?$meal_prices[$branch->id]:$meal_size->price }}" name="branch_price{{ $branch->id }}" id="branch_price{{ $branch->id }}" class="form-control branches_prices" placeholder="{{ __('admin.price') }}"/>
                                    </div> 
                                    @endforeach
                                </div>
                                @endif  
                                
                                <div class="form-group pt-4">
                                    <button type="submit" class="btn btn-primary">{{__('admin.submit')}}</button>
                                    <a class="btn btn-danger" href="{{ route('meal_sizes.index',['meal_id' => $meal->id]) }}">{{ __('admin.back') }}</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
<!-- End Row -->


@endsection
@section('script')
<script>

    $('#price').on('change',function(){
        var price = $(this).val();
        $('.branches_prices').val(price);
    });
</script>
@endsection
