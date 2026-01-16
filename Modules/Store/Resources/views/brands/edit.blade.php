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
                    <h6 class="card-title mb-1">{{__('admin.Brand')}}</h6>
                    
                </div>
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                         <div class="card-body">

                            <form action="{{ route('admin.brands.update',$brand->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                <div class="row">
                                     <div class="col-6">
                                        <div class="form-group">
                                            <label for="code">{{__('admin.code')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" id="code" name="code" value="{{ old('code',$brand->code) }}" class="form-control" required>
                                            @error('code')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label for="company_id">{{__('admin.Company')}}: <span class="tx-danger">*</span></label>
                                        <select name="company_id" id="company_id" class="form-control select2">
                                            @foreach($companies as $key => $company)

                                            <option value="{{$company->id}}" {{ old('company_id',$brand->company->id) == $company->id ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $company->name_ar : $company->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('company_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="name_en">{{__('admin.name_en')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_en" value="{{ old('name_en',$brand->name_en) }}" class="form-control" required>
                                            @error('name_en')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                  <div class="col-6">
                                        <div class="form-group">
                                            <label for="name_ar">{{__('admin.name_ar')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_ar" value="{{ old('name_ar',$brand->name_ar) }}" class="form-control" required>
                                            @error('name_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                
                                    <div class="col-6">
                                        <label for="status">{{__('admin.Status')}}<span class="red">*</span></label>
                                        <select name="status" class="form-control select2">
                                            <option value="1" {{ old('status',$brand->status) == 1 ? 'selected' : null }}>{{__('admin.Active')}}</option>
                                            <option value="0" {{ old('status',$brand->status) == 0 ? 'selected' : null }}>{{__('admin.Inactive')}}</option>
                                        </select>
                                        @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                     <div class="col-6">
                                        <label for="type">{{__('admin.type')}}: <span class="tx-danger">*</span></label>
                                        <select name="type" class="form-control select2">
                                            <option value="product" {{ old('type',$brand->type) == 'product' ? 'selected' : null }}>{{__('admin.product')}}</option>
                                            <option value="fixed_assets" {{ old('type',$brand->type) == 'fixed_assets' ? 'selected' : null }}>{{__('admin.fixed_assets')}}</option>
                                        </select>
                                        @error('type')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="row pt-4">
                                    <div class="col-12">
                                        <label for="logo">{{__('admin.logo')}}: <span class="tx-danger">*</span></label>
                                        <br>
                                        <div class="file-loading">
                                            <input type="file" name="logo" id="logo" class="file-input-overview" accept="image/*">
                                            <span class="form-text text-muted">logo width should be 500px x 500px</span>
                                            @error('logo')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                                
                                
                                <div class="form-group pt-4">
                                    <button type="submit" class="btn btn-primary">{{__('admin.Update_Brand')}}</button>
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
           $("#logo").fileinput({
               theme: "fas",
               maxFileCount: 1,
               allowedFileTypes: ['image'],
               showCancel: true,
               showRemove: true,
               showUpload: false,
               overwriteInitial: false,
               initialPreview: [
                    @if($brand->logo != '')
                    "{{ asset('public/uploads/brands/source/' . $brand->logo) }}",
                    @endif
                ],
                initialPreviewAsData: true,
                initialPreviewFileType: 'image',
                initialPreviewConfig: [
                    @if($brand->logo != '')
                    {
                        caption: "{{ $brand->logo }}",
                        size: '1111',
                        width: "120px",
                        url: "{{ route('admin.brands.remove_logo', ['brand_id' => $brand->id, '_token' => csrf_token()]) }}",
                        key: {{ $brand->id }}
                    }
                    @endif
                ]
           });

          
        });
  </script>

@endsection
