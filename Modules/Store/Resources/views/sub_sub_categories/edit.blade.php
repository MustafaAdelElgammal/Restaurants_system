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
                    <h6 class="card-title mb-1">{{__('admin.SubSubCategory')}}</h6>
                    
                </div>
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                          <div class="card-body">

                            <form action="{{ route('admin.sub_sub_categories.update',$sub_sub_category->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                 <div class="row">
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="code">{{__('admin.Code')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" id="code" name="code" value="{{ old('code',$sub_sub_category->code) }}" class="form-control" required>
                                            @error('code')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                 
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="name_en">{{__('admin.Name_En')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_en" value="{{ old('name_en',$sub_sub_category->name_en) }}" class="form-control" required>
                                            @error('name_en')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="name_ar">{{__('admin.Name_Ar')}}: <span class="tx-danger">*</span></label>
                                            <input type="text" name="name_ar" value="{{ old('name_ar',$sub_sub_category->name_ar) }}" class="form-control" required>
                                            @error('name_ar')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    
                                    



                                </div>
                                 <div class="row">
                                    <div class="col-4">
                                        <label for="company_id">{{__('admin.Company')}}: <span class="tx-danger">*</span></label>
                                        <select name="company_id" id="company_id" class="form-control select2">
                                            @foreach($companies as $key => $company)

                                            <option value="{{$company->id}}" {{ old('company_id',$sub_sub_category->company->id) == $company->id ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $company->name_ar : $company->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('company_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    
                                     <div class="col-4">
                                        <label for="brand_id">{{__('admin.brand')}}: <span class="tx-danger">*</span></label>
                                        <select name="brand_id" id="brand_id" class="form-control select2" required>
                                            <option></option>
                                            @foreach($brands as $key => $brand)

                                            <option value="{{$brand->id}}" {{ old('brand_id',$sub_sub_category->brand_id) ==$brand->id ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $brand->name_ar : $brand->name_en}}</option>
                                            @endforeach

                                        </select>
                                        @error('brand_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                   <div class="col-4">
                                        <label for="category_id">{{__('admin.ProductCategory')}}: <span class="tx-danger">*</span></label>
                                        <select name="category_id" id="category_id" class="form-control select2" required>
                                            <option></option>
                                            @foreach($categories as $key => $category)
                                                <option value="{{$category->id}}" {{ old('category_id',$sub_sub_category->category_id) ==$category->id ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $category->name_ar : $category->name_en}}</option>
                                            @endforeach
                                        </select>
                                        @error('category_id')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                 <div class="row">
                                        <div class="col-12">
                                            <label for="product_sub_category_id">{{__('admin.SubSubCategory')}}: <span class="tx-danger">*</span></label>
                                            
                                            <select name="product_sub_category_id" id="product_sub_category_id" class="form-control select2">
                                                <option></option>
                                                @foreach($product_sub_categories as $key => $category)
                                                    <option value="{{$category->id}}" {{ old('product_sub_category_id') == $category->id ? 'selected' : null }} ? 'selected' : null }}>{{session()->get('locale')=='ar' ? $category->name_ar : $category->name_en}}</option>
                                                @endforeach
                                            </select>
                                            @error('product_sub_category_id')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                              
                                <div class="row">
                                     <div class="col-6">
                                        <label for="type">{{__('admin.type')}}: <span class="tx-danger">*</span></label>
                                        <select name="type" class="form-control select2" required>
                                            <option></option>
                                            <option value="product" {{ old('type',$sub_sub_category->type) == 'product' ? 'selected' : null }}>{{__('admin.product')}}</option>
                                            <option value="fixed_assets" {{ old('type',$sub_sub_category->type) == 'fixed_assets' ? 'selected' : null }}>{{__('admin.fixed_assets')}}</option>
                                        </select>
                                        @error('type')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="col-6">
                                        <label for="status">{{__('admin.Status')}}: <span class="tx-danger">*</span></label>
                                        <select name="status" class="form-control select2">
                                            <option value="1" {{ old('status',$sub_sub_category->status) == 1 ? 'selected' : null }}>{{__('admin.Active')}}</option>
                                            <option value="0" {{ old('status',$sub_sub_category->status) == 0 ? 'selected' : null }}>{{__('admin.Inactive')}}</option>
                                        </select>
                                        @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>


                                <div class="form-group pt-4">
                                    <button type="submit" class="btn btn-primary">{{__('admin.Update_ProductCategory')}}</button>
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
            $(function() {
        var locale = "{{session('locale') == 'en' ? 'en' : 'ar'}}";
        $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
        $("#brand_id").on('change',function(){
            let brand_id = $(this).val();
            $.ajax({
                url:"{{url('admin/ProductSubCategory/getProductCategories')}}",
                type:'get',
                data:{brand_id :brand_id},
                success:function(response){
                    console.log(response.data);
                    $('#category_id').empty();
                    $('#category_id').append(`<option></option>`);
                    response.data.forEach(function(item){
                        let name = locale  == 'en' ? item.name_en : item.name_ar
                         $('#category_id').append(new Option(name, item.id));
                        
                    });
                },
                error:function(){},
                
            });
            
        });
           $("#category_id").on('change',function(){
            let category_id = $(this).val();
            $.ajax({
                url:"{{url('admin/SubSubCategory/getProductSubCategories')}}",
                type:'get',
                data:{category_id :category_id},
                success:function(response){
                    console.log(response.data);
                    $('#product_sub_category_id').empty();
                    $('#product_sub_category_id').append(`<option></option>`);
                    response.data.forEach(function(item){
                        let name = locale  == 'en' ? item.name_en : item.name_ar
                         $('#product_sub_category_id').append(new Option(name, item.id));
                        
                    });
                },
                error:function(){},
                
            });
            
        });
 
           

    });

  </script>

@endsection
