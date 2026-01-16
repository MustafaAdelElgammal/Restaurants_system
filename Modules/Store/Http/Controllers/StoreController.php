<?php

namespace Modules\Store\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Store\Entities\Store;
use Modules\Site\Entities\Country;
use Modules\Site\Entities\Region;
use Modules\Site\Entities\Area;
use Modules\Admin\Entities\Company;
use Modules\Restaurant\Entities\Branch;
// use Modules\Hr\Entities\Employee;
use Modules\Store\Entities\ProductStore;

class StoreController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware(['permission:show_store|add_store|update_store|delete_store']);

              
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(!auth('admin')->user()->can('show_store')){
            return redirect()->back();
        }
        $stores = Store::orderBy('code','asc')->get();
        return view('store::stores.index',compact('stores'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
         if(!auth('admin')->user()->can('add_store')){
            return redirect()->back();
        }
        $companies = Company::where('status',1)->get();
        $branches = Branch::where('status',1)->get();
        $employees = Employee::where('status',1)->get();
        $countries = Country::where('status',1)->get();
        return view('store::stores.create',compact('companies','branches','employees','countries'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $input = $request->except(['_token']);

        $store = Store::create($input);
        
        return redirect()->route('admin.stores.index')->with([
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
        return view('store::stores.show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(!auth('admin')->user()->can('update_store')){
            return redirect()->back();
        }
        $store = Store::findOrFail($id);
        $companies = Company::where('status',1)->get();
        $branches = Branch::where('status',1)->get();
        $employees = Employee::where('status',1)->get();
        $countries = Country::where('status',1)->get();
        $regions = Region::where('status',1)->get();
        $areas = Area::where('status',1)->get();
        return view('store::stores.edit',compact('store','companies','branches','employees','countries','regions','areas'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
       
        $store = Store::findOrFail($id);
        $input = $request->except(['_token']);
        
        $store = $store->update($input);

        return redirect()->route('admin.stores.index')->with([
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
        if(!auth('admin')->user()->can('delete_store')){
            return redirect()->back();
        }
        $store = Store::findOrFail($id);

        
        $store->delete();

        return redirect()->route('admin.stores.index')->with([
            'message' => 'Deleted successfully',
        ]);
    }
   
    
    public function deleteall(Request $request)
    {
        $ids = $request->ids;
        foreach($ids as $id){
            
        $store = Store::find('id',$id);
        
            $store->delete();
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
            $store=Store::findOrFail($id);
            $store->status = !$store->status ? 1 : 0;
            $store->save();
            $array[$id] = $store->status ? __('admin.Active') : __('admin.Inactive');  
            
        }
        return response()->json([
            'array' => $array
        ]);
    }
   public function get_stores(Request $request){
        $stores = Store::where('type',$request->from)->get(['id','name_en','name_ar']);
        return response()->json($stores);
    }
    public function get_product_stores(Request $request){
        // $store_ids = ProductStore::where('product_id',$request->product_id)->pluck('store_id')->toArray();
        // $stores = Store::whereIn('id',$store_ids)->get(['id','name_en','name_ar']);
        $stores = Store::get(['id','name_en','name_ar']);
        return response()->json($stores);
    }
   
}
