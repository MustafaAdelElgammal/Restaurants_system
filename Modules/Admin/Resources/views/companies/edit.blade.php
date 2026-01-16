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
                    <h6 class="card-title mb-1">{{__('admin.Company')}}</h6>
                    
                </div>
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                          <div class="card-body">

                            <form action="{{ route('admin.companies.update',$company->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                 <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="code">{{__('admin.Code')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" id="code" name="code" value="{{ old('code',$company->code) }}" class="form-control" required>
                                            @error('code')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="address">{{__('admin.Address')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="address" value="{{ old('address',$company->address) }}" class="form-control" required>
                                            @error('address')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="name_en">{{__('admin.Name_En')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_en" value="{{ old('name_en',$company->name_en) }}" class="form-control" required>
                                            @error('name_en')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="name_ar">{{__('admin.Name_Ar')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_ar" value="{{ old('name_ar',$company->name_ar) }}" class="form-control" required>
                                            @error('name_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="phone1">{{__('admin.Phone1')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="phone1" value="{{ old('phone1',$company->phone1) }}" class="form-control" required>
                                            @error('phone1')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="phone2">{{__('admin.Phone2')}}: <span class="tx-danger">*</span></label>
                                            <input type="phone2" name="phone2" value="{{ old('phone2',$company->phone2) }}" class="form-control" required>
                                            @error('phone2')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="phone3">{{__('admin.Phone3')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" id="summernote" name="phone3" value="{{ old('phone3',$company->phone3) }}" class="form-control" required>
                                            @error('phone3')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    
                                    
                                     <div class="col-4">
                                        <label for="country_id">{{__('admin.Country')}}: <span class="tx-danger">*</span></label>
                                        <select name="country_id" id="country_id" class="form-control select2">
                                            <option></option>
                                            @foreach($countries as $key => $country)

                                            <option value="{{$country->id}}" {{ old('country_id',$company->country->id) == $country->id ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $country->name_ar : $country->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('country_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                     <div class="col-4">
                                        <label for="region_id">{{__('admin.Region')}}: <span class="tx-danger">*</span></label>
                                        <select name="region_id" id="region_id" class="form-control select2">
                                            <option value="{{$company->region->id}}" {{ old('region_id',$company->region->id)  }}>{{session()->get('locale')=='ar' ? $company->region->name_ar : $company->region->name_en}}</option>
                                        </select>
                                        @error('region_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                     <div class="col-4">
                                        <label for="area_id">{{__('admin.Area')}}: <span class="tx-danger">*</span></label>
                                        <select name="area_id" id="area_id" class="form-control select2">
                                            <option value="{{$company->area->id}}" {{ old('area_id',$company->area->id) }}>{{session()->get('locale')=='ar' ? $company->area->name_ar : $company->area->name_en}}</option>
                                        </select>
                                        @error('area_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>

                                <div class="row pt-4">
                                    <div class="col-12">
                                        <label for="image">{{__('admin.Image')}}: <span class="tx-danger">*</span></label>
                                        <br>
                                        <div class="file-loading">
                                            <input type="file" name="image" id="image" class="file-input-overview" accept="image/*">
                                            <span class="form-text text-muted">Image width should be 500px x 500px</span>
                                            @error('image')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>

                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <label for="status">{{__('admin.Status')}}: <span class="tx-danger">*</span></label>
                                        <select name="status" class="form-control select2">
                                            <option value="1" {{ old('status',$company->status) == 1 ? 'selected' : null }}>{{__('admin.Active')}}</option>
                                            <option value="0" {{ old('status',$company->status) == 0 ? 'selected' : null }}>{{__('admin.Inactive')}}</option>
                                        </select>
                                        @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>


                                <div class="form-group pt-4">
                                    <button type="submit" class="btn btn-primary">{{__('admin.Update_Company')}}</button>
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
           $("#image").fileinput({
               theme: "fas",
               maxFileCount: 1,
               allowedFileTypes: ['image'],
               showCancel: true,
               showRemove: true,
               showUpload: false,
               overwriteInitial: false,
               initialPreview: [
                    @if($company->image != '')
                    "{{ asset('public/uploads/companies/source/' . $company->image) }}",
                    @endif
                ],
                initialPreviewAsData: true,
                initialPreviewFileType: 'image',
                initialPreviewConfig: [
                    @if($company->image != '')
                    {
                        caption: "{{ $company->image }}",
                        size: '1111',
                        width: "120px",
                        url: "{{ route('admin.companies.remove_image', ['company_id' => $company->id, '_token' => csrf_token()]) }}",
                        key: {{ $company->id }}
                    }
                    @endif
                ]
           });

            
        });
  </script>

@endsection
