<?php

namespace Modules\Store\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Store\Entities\Brand;
use Modules\Store\Entities\ProductCategory;
use Modules\Store\Entities\BrandCategory;
use Modules\Admin\Entities\Company;
use App\Traits\StoreImageTrait;
use Illuminate\Support\Facades\File;
class BrandController extends Controller
{
     use StoreImageTrait;
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware(['permission:show_brand|add_brand|update_brand|delete_brand']);

              
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(!auth('admin')->user()->can('show_brand')){
            return redirect()->back();
        }
        $brands = Brand::where('type',request()->input('type'))->get();
        return view('store::brands.index',compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
         if(!auth('admin')->user()->can('add_brand')){
            return redirect()->back();
        }
        $companies = Company::where('status',1)->get();
        $product_categories = ProductCategory::where('status',1)->get();
        return view('store::brands.create',compact('companies','product_categories'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $logoname= $this->verifyAndStoreImage($request,"logo",'public/uploads/brands/source','public/uploads/brands/resize200','public/uploads/brands/resize800');
        $input = $request->except(['_token','logo']);

        $input['logo'] = $logoname;
        // $brand->product_categories()->attach($request->product_category_id);
        $brand = Brand::create($input);
        return redirect()->route('admin.brands.index',['type'=>$brand->type])->with([
            'message' => 'Created successfully',
        ]);

    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('store::brands.show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(!auth('admin')->user()->can('update_brand')){
            return redirect()->back();
        }
        $brand = Brand::findOrFail($id);
        $companies = Company::where('status',1)->get();
        $product_categories = ProductCategory::where('status',1)->get();
        return view('store::brands.edit',compact('brand','companies','product_categories'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
       
        $brand = Brand::findOrFail($id);
        $logoname= $this->verifyAndUpdateImage($brand->logo,$request,"logo",'public/uploads/brands/source','public/uploads/brands/resize200','public/uploads/brands/resize800');
        $input = $request->except(['_token','logo']);

        $input['logo'] = $logoname;
        // $brand->product_categories()->sync($request->product_category_id);
         $brand->update($input);

        return redirect()->route('admin.brands.index',['type'=>$brand->type])->with([
            'message' => 'Updated successfully',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        if(!auth('admin')->user()->can('delete_brand')){
            return redirect()->back();
        }
        $brand = Brand::findOrFail($id);

        if ($brand->logo && File::exists('uploads/brands/source/'. $brand->logo)){
            unlink('uploads/brands/source/'. $brand->logo);
            unlink('uploads/brands/resize200/'. $brand->logo);
            unlink('uploads/brands/resize800/'. $brand->logo);
        }
        
        $brand->delete();

        return redirect()->route('admin.brands.index',['type'=>$brand->type])->with([
            'message' => 'Deleted successfully',
        ]);
    }
    public function remove_logo(Request $request)
    {

        $brand = Brand::findOrFail($request->brand_id);
        if (File::exists('uploads/brands/source/'. $brand->logo)){
            unlink('uploads/brands/source/'. $brand->logo);
            unlink('uploads/brands/resize200/'. $brand->logo);
            unlink('uploads/brands/resize800/'. $brand->logo);
        }
        $brand->logo=null;
        $brand->save();
        return true;
    }
    // public function remove_video(Request $request)
    // {

    //     $brand = Brand::findOrFail($request->brand_id);
    //     if (File::exists('uploads/brands/source/'. $brand->video)){
    //         unlink('uploads/brands/source/'. $brand->video);
    //     }
    //     $brand->video=null;
    //     $brand->save();
    //     return true;
    // }
    public function deleteall(Request $request)
    {
        $ids = $request->ids;
        foreach($ids as $id){
            
        $brand = Brand::find('id',$id);
         if ($brand->logo && File::exists('uploads/brands/source/'. $brand->logo)){
            unlink('uploads/brands/source/'. $brand->logo);
            unlink('uploads/brands/resize200/'. $brand->logo);
            unlink('uploads/brands/resize800/'. $brand->logo);
        };
        
            $brand->delete();
        }
        return response()->json([
            'success' => 'Deleted successfully'
        ]);
    }
    public function publish_or_unpublish(Request $request)
    {
        $ids = $request->ids;
        $array=[];
        foreach($ids as $id){
            $brand=Brand::findOrFail($id);
            $brand->status = !$brand->status ? 1 : 0;
            $brand->save();
            $array[$id] = $brand->status ? 'Active' : 'Inactive';  
            
        }
        return response()->json([
            'array' => $array
        ]);
    }
}
