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
                    <h6 class="card-title mb-1">{{__('admin.Unit')}}</h6>
                    
                </div>
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                         <div class="card-body">

                            <form action="{{ route('admin.units.update',$unit->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                <div class="row">
                                     <div class="col-4">
                                        <div class="form-group">
                                            <label for="code">{{__('admin.code')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" id="code" name="code" value="{{ old('code',$unit->code) }}" class="form-control" required>
                                            @error('code')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="name_en">{{__('admin.name_en')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_en" value="{{ old('name_en',$unit->name_en) }}" class="form-control" required>
                                            @error('name_en')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                  <div class="col-4">
                                        <div class="form-group">
                                            <label for="name_ar">{{__('admin.name_ar')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_ar" value="{{ old('name_ar',$unit->name_ar) }}" class="form-control" required>
                                            @error('name_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                  
                                  <div class="col-6">
                                        <div class="form-group">
                                            <label for="coefficient">{{__('admin.coefficient')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="coefficient" value="{{ old('coefficient',$unit->coefficient) }}" class="form-control" required>
                                            @error('coefficient')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                     <div class="col-6">
                                        <label for="related_unit">{{__('admin.related_unit')}}: <span class="tx-danger">*</span></label>
                                        <select name="related_unit" id="related_unit" class="form-control select2" required>
                                            @foreach($units as $key => $unit)

                                            <option value="{{$unit->id}}" {{ old('related_unit',$unit->related_unit) == $unit->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $unit->name_ar :  $unit->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('related_unit')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                   
                                    
                
                                    
                                </div>
                                <div class="row">
                                   
                                    
                                    <div class="col-4">
                                        <label for="company_id">{{__('admin.Company')}}: <span class="tx-danger">*</span></label>
                                        <select name="company_id" id="company_id" class="form-control select2">
                                            @foreach($companies as $key => $company)

                                            <option value="{{$company->id}}" {{ old('company_id',$unit->company_id) == $company->id ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $company->name_ar : $company->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('company_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                   
                                    <div class="col-4">
                                        <label for="branch_id">{{__('admin.branch')}}: <span class="tx-danger">*</span></label>
                                        <select name="branch_id" id="branch_id" class="form-control select2">
                                            @foreach($branches as $key => $branch)

                                            <option value="{{$branch->id}}" {{ old('branch_id',$unit->branch->id) == $branch->id ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $branch->title_ar : $branch->title_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('branch_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                   
                                   
                                    <div class="col-4">
                                        <label for="status">{{__('admin.Status')}}<span class="red">*</span></label>
                                        <select name="status" class="form-control select2">
                                            <option value="1" {{ old('status',$unit->status) == 1 ? 'selected' : null }}>{{__('admin.Active')}}</option>
                                            <option value="0" {{ old('status',$unit->status) == 0 ? 'selected' : null }}>{{__('admin.Inactive')}}</option>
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
