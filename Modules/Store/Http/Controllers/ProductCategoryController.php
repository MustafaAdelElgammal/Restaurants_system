<?php

namespace Modules\Store\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Store\Entities\ProductCategory;
use Modules\Store\Entities\BrandCategory;
use Modules\Store\Entities\Brand;
use Modules\Admin\Entities\Company;
use Illuminate\Support\Facades\File;
class ProductCategoryController extends Controller
{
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

        $product_categories = ProductCategory::where('type',$type)->get();
        
        return view('store::product_categories.index',compact('product_categories','type'));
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
        $type = request()->input('type');
        $companies=Company::where('status',1)->get();
        $brands=Brand::where('type',$type)->where('status',1)->get();
        return view('store::product_categories.create',compact('companies','brands','type'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $input = $request->except(['_token']);
        // $product_category->brands()->sync($request->brand_id);
        $product_category = ProductCategory::create($input);

        return redirect()->route('admin.product_categories.index',['type'=>$product_category->type])->with([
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
        return view('store::product_categories.show');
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
        $product_category = ProductCategory::findOrFail($id);
        $brands=Brand::where('type',$product_category->type)->where('status',1)->get();
        return view('store::product_categories.edit',compact('product_category','companies','brands'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $product_category = ProductCategory::findOrFail($id);
        $input = $request->except(['_token']);
        // $product_category->brands()->sync($request->brand_id);
         $product_category->update($input);

        return redirect()->route('admin.product_categories.index',['type'=>$product_category->type])->with([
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
        if(!auth('admin')->user()->can('delete_product_category')){
            return redirect()->back();
        }
        $product_category = ProductCategory::findOrFail($id);

      
        $product_category->delete();

        return redirect()->route('admin.product_categories.index',['type'=>$product_category->type])->with([
            'message' => 'Deleted successfully',
        ]);
    }
   
  
    public function deleteall(Request $request)
    {
        $ids = $request->ids;
        ProductCategory::whereIn('id',$ids)->delete();
        return response()->json([
            'success' => 'Deleted successfully'
        ]);
    }
}
