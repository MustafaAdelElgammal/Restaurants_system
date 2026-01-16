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

                            <form action="{{ route('admin.brands.store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="code">{{__('admin.code')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" id="code" name="code" value="{{ old('code') }}" class="form-control" readonly>
                                            @error('code')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label for="company_id">{{__('admin.Company')}}: <span class="tx-danger">*</span></label>
                                        <select name="company_id" id="company_id" class="form-control select2">
                                            @foreach($companies as $key => $company)

                                            <option value="{{$company->id}}" {{ old('company_id') == $company->id ? 'selected' : null }}>{{session()->get('locale') == 'ar' ? $company->name_ar :  $company->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('company_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                   
                                    
                
                                    
                                </div>
                                 <div class="row">
                                 
                                    <!--  <div class="col-6">-->
                                    <!--    <label for="product_category_id">{{__('admin.product_category')}}: <span class="tx-danger">*</span></label>-->
                                    <!--    <select name="product_category_id[]" id="product_category_id" class="form-control select2" multiple>-->
                                    <!--        @foreach($product_categories as $key => $product_category)-->

                                    <!--        <option value="{{$product_category->id}}" {{ old('product_category_id') == $product_category->id ? 'selected' : null }} ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $product_category->name_ar : $product_category->name_en}}</option>-->
                                    <!--        @endforeach-->

                                    <!--    </select>-->
                                    <!--    @error('product_category_id')<span class="text-danger">{{ $message }}</span>@enderror-->
                                    <!--</div>-->
                                   <div class="col-6">
                                        <div class="form-group">
                                            <label for="name_en">{{__('admin.name_en')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_en" value="{{ old('name_en') }}" class="form-control" required>
                                            @error('name_en')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="name_ar">{{__('admin.name_ar')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_ar" value="{{ old('name_ar') }}" class="form-control" required>
                                            @error('name_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label for="status">{{__('admin.Status')}}: <span class="tx-danger">*</span></label>
                                        <select name="status" class="form-control select2">
                                            <option value="1"  selected>{{__('admin.Active')}}</option>
                                            <option value="0" >{{__('admin.Inactive')}}</option>
                                        </select>
                                        @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="col-6">
                                        <label for="type">{{__('admin.type')}}: <span class="tx-danger">*</span></label>
                                        <select name="type" class="form-control select2">
                                            <option value="product" {{ old('type') == 'product' ? 'selected' : null }}>{{__('admin.product')}}</option>
                                            <option value="fixed_assets" {{ old('type') == 'fixed_assets' ? 'selected' : null }}>{{__('admin.fixed_assets')}}</option>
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
                                    <button type="submit" class="btn btn-primary">{{__('admin.Add_Brand')}}</button>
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
        $("#logo").fileinput({
            theme: "fas"
            , maxFileCount: 1
            , allowedFileTypes: ['image']
            , showCancel: true
            , showRemove: true
            , showUpload: false
            , overwriteInitial: false
        });
       
    });

</script>

@endsection
