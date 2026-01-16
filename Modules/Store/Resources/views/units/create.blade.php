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

                            <form action="{{ route('admin.units.store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="code">{{__('admin.code')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" id="code" name="code" value="{{ old('code') }}" class="form-control" readonly>
                                            @error('code')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="name_en">{{__('admin.name_en')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_en" value="{{ old('name_en') }}" class="form-control" required>
                                            @error('name_en')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="name_ar">{{__('admin.name_ar')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_ar" value="{{ old('name_ar') }}" class="form-control" required>
                                            @error('name_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    
                                     <div class="col-6">
                                        <div class="form-group">
                                            <label for="coefficient">{{__('admin.coefficient')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="coefficient" value="{{ old('coefficient',1) }}" class="form-control" required>
                                            @error('coefficient')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                      <div class="col-6">
                                        <label for="related_unit">{{__('admin.related_unit')}}: <span class="tx-danger">*</span></label>
                                        <select name="related_unit" id="related_unit" class="form-control select2" >
                                            @foreach($units as $key => $unit)

                                            <option value="{{$unit->id}}" {{ old('related_unit') == $unit->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $unit->name_ar :  $unit->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('related_unit')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    
                                    
                                     <div class="col-4">
                                        <label for="company_id">{{__('admin.Company')}}: <span class="tx-danger">*</span></label>
                                        <select name="company_id" id="company_id" class="form-control select2" required>
                                            @foreach($companies as $key => $company)

                                            <option value="{{$company->id}}" {{ old('company_id') == $company->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $company->title_ar :  $company->title_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('company_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="col-4">
                                        <label for="branch_id">{{__('admin.branch')}}: <span class="tx-danger">*</span></label>
                                        <select name="branch_id" id="branch_id" class="form-control select2" required>
                                            @foreach($branches as $key => $branch)

                                            <option value="{{$branch->id}}" {{ old('branch_id') == $branch->id ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $branch->name_ar : $branch->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('branch_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                  
                                    
                                    <div class="col-4">
                                        <label for="status">{{__('admin.Status')}}: <span class="tx-danger">*</span></label>
                                        <select name="status" class="form-control select2">
                                            <option value="1"  selected>{{__('admin.Active')}}</option>
                                            <option value="0" >{{__('admin.Inactive')}}</option>
                                        </select>
                                        @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                               
          
                                    
                                     
                
                              
                              
                
                                <div class="form-group pt-4">
                                    <button type="submit" class="btn btn-primary">{{__('admin.Add')}}</button>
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
<!-- Select2 js-->
<script src="{{asset('backend/assets/plugins/select2/js/select2.min.js')}}"></script>

<!-- Form-layouts-->
<script src="{{asset('backend/assets/js/form-layouts.js')}}"></script>
<!-- Form-elements js-->
<script src="{{asset('backend/assets/js/advanced-form-elements.js')}}"></script>

<script>
    $(function() {
      
       
    });

</script>

@endsection
