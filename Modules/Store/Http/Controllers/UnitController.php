<?php

namespace Modules\Store\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Store\Entities\Unit;
use Modules\Admin\Entities\Country;
use Modules\Admin\Entities\Company;
use Modules\Restaurant\Entities\Branch;
use Modules\Store\Entities\Employee;
class UnitController extends Controller
{ public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware(['permission:show_unit|add_unit|update_unit|delete_unit']);

              
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(!auth('admin')->user()->can('show_unit')){
            return redirect()->back();
        }
        $units = Unit::orderBy('code','asc')->get();
        return view('store::units.index',compact('units'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
         if(!auth('admin')->user()->can('add_unit')){
            return redirect()->back();
        }
        $companies = Company::where('status',1)->get();
        $branches = Branch::where('status',1)->get();
        $units = Unit::where('status',1)->get();
        return view('store::units.create',compact('units','companies','branches'));
    }

    /**
     * Unit a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $input = $request->except(['_token']);

        $unit = Unit::create($input);
        
        return redirect()->route('admin.units.index')->with([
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
        return view('store::units.show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(!auth('admin')->user()->can('update_unit')){
            return redirect()->back();
        }
        $unit = Unit::findOrFail($id);
        $companies = Company::where('status',1)->get();
        $branches = Branch::where('status',1)->get();
        $units = Unit::where('status',1)->get();
        return view('store::units.edit',compact('units','unit','companies','branches'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
       
        $unit = Unit::findOrFail($id);
        $input = $request->except(['_token']);
        
        $unit = $unit->update($input);

        return redirect()->route('admin.units.index')->with([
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
        if(!auth('admin')->user()->can('delete_unit')){
            return redirect()->back();
        }
        $unit = Unit::findOrFail($id);

        
        $unit->delete();

        return redirect()->route('admin.units.index')->with([
            'message' => 'Deleted successfully',
        ]);
    }
   
    public function deleteall(Request $request)
    {
        $ids = $request->ids;
        foreach($ids as $id){
            
        $unit = Unit::find('id',$id);
        
            $unit->delete();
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
            $unit=Unit::findOrFail($id);
            $unit->status = !$unit->status ? 1 : 0;
            $unit->save();
            $array[$id] = $unit->status ? __('admin.Active') : __('admin.Inactive');  
            
        }
        return response()->json([
            'array' => $array
        ]);
    }
    public function get_units(Request $request){
        $units = Unit::where('type',$request->from)->get(['id','name_en','name_ar']);
        return response()->json($units);
    }
}
