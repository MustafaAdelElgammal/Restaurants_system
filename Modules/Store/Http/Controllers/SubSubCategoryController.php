<?php

namespace Modules\Store\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Store\Entities\SubSubCategory;
use Modules\Store\Entities\ProductSubCategory;
use Modules\Store\Entities\BrandCategory;
use Modules\Store\Entities\Brand;
use Modules\Erp\Entities\Company;
use Illuminate\Support\Facades\File;
use Modules\Store\Entities\ProductCategory;

class SubSubCategoryController extends Controller
{
    private $admin;
     public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware(['permission:show_product_category|add_product_category|update_product_category|delete_product_category']);

              
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(!auth('admin')->user()->can('show_product_category')){
            return redirect()->back();
        }
        $type = request()->input('type');
        $sub_sub_categories = SubSubCategory::with(['products' => function ($query) {
        $query->withCount('st_trans_details');
    }])->where('type',$type)->get();
        return view('store::sub_sub_categories.index',compact('sub_sub_categories','type'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
         if(!auth('admin')->user()->can('add_product_category')){
            return redirect()->back();
        }
        $companies=Company::where('status',1)->get();
        $type = request()->input('type');
        $categories=ProductCategory::where('type',$type)->where('status',1)->get();
        $product_sub_categories =ProductSubCategory::where('type',$type)->where('status',1)->get();
        $brands=Brand::where('type',$type)->where('status',1)->get();

        //  $latest_number = 1;
        // $latest = SubSubCategory::latest()->first();
        // if ($latest) {
        //     $latest_number = $latest->invoice_number + 1;
        // }
        return view('store::sub_sub_categories.create',compact('companies','brands','categories','type','product_sub_categories'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $input = $request->except(['_token']);
        // $sub_sub_category->brands()->sync($request->brand_id);
        $sub_sub_category = SubSubCategory::create($input);

        return redirect()->route('admin.sub_sub_categories.index',['type'=>$sub_sub_category->type])->with([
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
        return view('store::sub_sub_categories.show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(!auth('admin')->user()->can('update_product_category')){
            return redirect()->back();
        }
        $companies=Company::where('status',1)->get();
        $sub_sub_category = SubSubCategory::findOrFail($id);
        $brands=Brand::where('type',$sub_sub_category->type)->where('status',1)->get();
        $categories=ProductCategory::where('type',$sub_sub_category->type)->where('brand_id',$sub_sub_category->brand_id)->where('status',1)->get();
        $product_sub_categories =ProductSubCategory::where('type',$sub_sub_category->type)->where('status',1)->get();

        return view('store::sub_sub_categories.edit',compact('sub_sub_category','companies','brands','categories','product_sub_categories'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $sub_sub_category = SubSubCategory::findOrFail($id);
        $input = $request->except(['_token']);
        // $sub_sub_category->brands()->sync($request->brand_id);
        $sub_sub_category->update($input);

        return redirect()->route('admin.sub_sub_categories.index',['type'=>$sub_sub_category->type])->with([
            'message' => 'Updated successfully',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(Request $requset ,$id)
    {
        if(!auth('admin')->user()->can('delete_product_category')){
            return redirect()->back();
        }
        $sub_sub_category = SubSubCategory::findOrFail($id);
       
      
        $sub_sub_category->delete();
    
        return redirect()->route('admin.sub_sub_categories.index',['type'=>$sub_sub_category->type])->with([
            'message' => 'Deleted successfully',
        ]);
    }
   
  
    public function deleteall(Request $request)
    {
        // $ids = $request->ids;
        // SubSubCategory::whereIn('id',$ids)->delete();
        return response()->json([
            'success' => 'Deleted successfully'
        ]);
    }
    
  
    public function getProductSubCategories(Request $request){
        $productCategory = ProductCategory::find($request->category_id);
        if(!$productCategory){
            return response()->json(['data'=>[]],200);
        }
        $productSubCategories = ProductSubCategory::where('category_id',$productCategory->id)->get(['id','name_en','name_ar']);
        return response()->json(['data'=>$productSubCategories],200);

        
    }
}
