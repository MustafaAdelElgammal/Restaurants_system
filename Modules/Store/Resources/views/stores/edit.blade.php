@extends('admin::layouts.admin')
@section('style')

@endsection
@section('content')
<!-- Row -->

<div class="row">
    <div class="col-lg-12 col-md-12">
        <div class="card custom-card">
            <div class="card-body">
                <div>
                    <h6 class="card-title mb-1">{{__('admin.Store')}}</h6>
                    
                </div>
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                         <div class="card-body">

                            <form action="{{ route('admin.stores.update',$store->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                <div class="row">
                                     <div class="col-4">
                                        <div class="form-group">
                                            <label for="code">{{__('admin.code')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" id="code" name="code" value="{{ old('code',$store->code) }}" class="form-control" required>
                                            @error('code')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="name_en">{{__('admin.name_en')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_en" value="{{ old('name_en',$store->name_en) }}" class="form-control" required>
                                            @error('name_en')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                  <div class="col-4">
                                        <div class="form-group">
                                            <label for="name_ar">{{__('admin.name_ar')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_ar" value="{{ old('name_ar',$store->name_ar) }}" class="form-control" required>
                                            @error('name_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <label for="country_id">{{__('admin.County')}}: <span class="tx-danger">*</span></label>
                                        <select name="country_id" id="country_id" class="form-control select2" required>
                                            @foreach($countries as $key => $country)

                                            <option value="{{$country->id}}" {{ old('country_id',$store->country->id) == $country->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $country->name_ar :  $country->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('country_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                     <div class="col-4">
                                        <label for="region_id">{{__('admin.Region')}}: <span class="tx-danger">*</span></label>
                                        <select name="region_id" id="region_id" class="form-control select2">
                                            <option value=""></option>
                                             @foreach($regions as $key => $region)

                                            <option value="{{$region->id}}" {{ old('region_id',$store->region->id) == $region->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $region->name_ar :  $region->name_en}}</option>
                                            @endforeach
                                        </select>
                                        @error('region_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                     <div class="col-4">
                                        <label for="area_id">{{__('admin.Area')}}: <span class="tx-danger">*</span></label>
                                        <select name="area_id" id="area_id" class="form-control select2">
                                             <option value=""></option>
                                              @foreach($areas as $key => $area)

                                            <option value="{{$area->id}}" {{ old('area_id',$store->area->id) == $area->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $area->name_ar :  $area->name_en}}</option>
                                            @endforeach
                                           
                                        </select>
                                        @error('area_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                  <div class="col-12">
                                        <div class="form-group">
                                            <label for="address">{{__('admin.address')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="address" value="{{ old('address',$store->address) }}" class="form-control" required>
                                            @error('address')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    
                                   
                                    
                
                                    
                                </div>
                                <div class="row">
                                   
                                    
                                    <div class="col-3">
                                        <label for="company_id">{{__('admin.Company')}}: <span class="tx-danger">*</span></label>
                                        <select name="company_id" id="company_id" class="form-control select2">
                                            @foreach($companies as $key => $company)

                                            <option value="{{$company->id}}" {{ old('company_id',$store->company->id) == $company->id ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $company->name_ar : $company->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('company_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                   
                                    <div class="col-3">
                                        <label for="branch_id">{{__('admin.branch')}}: <span class="tx-danger">*</span></label>
                                        <select name="branch_id" id="branch_id" class="form-control select2">
                                            @foreach($branches as $key => $branch)

                                            <option value="{{$branch->id}}" {{ old('branch_id',$store->branch->id) == $branch->id ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $branch->name_ar : $branch->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('branch_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="col-3">
                                        <label for="employee_id">{{__('admin.employee')}}: <span class="tx-danger">*</span></label>
                                        <select name="employee_id" id="employee_id" class="form-control select2" required>
                                            @foreach($employees as $key => $employee)

                                            <option value="{{$employee->id}}" {{ old('employee_id',$store->employee_id) == $employee->id ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $employee->name_ar : $employee->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('employee_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                   
                                    <div class="col-3">
                                        <label for="status">{{__('admin.Status')}}<span class="red">*</span></label>
                                        <select name="status" class="form-control select2">
                                            <option value="1" {{ old('status',$store->status) == 1 ? 'selected' : null }}>{{__('admin.Active')}}</option>
                                            <option value="0" {{ old('status',$store->status) == 0 ? 'selected' : null }}>{{__('admin.Inactive')}}</option>
                                        </select>
                                        @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                              

                                   

                                
                                
                                <div class="form-group pt-4">
                                    <button type="submit" class="btn btn-primary">{{__('admin.Update')}}</button>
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
        $(function(){
           

          
        });
  </script>

@endsection
