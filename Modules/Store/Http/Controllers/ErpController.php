<?php

namespace Modules\Erp\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Site\Entities\Region;
use Modules\Site\Entities\Area;
use Modules\Store\Entities\Store;
use Modules\Store\Entities\ProductStore;
use Modules\Hr\Entities\Employee;
use Modules\Hr\Entities\Department;
use Modules\ReceivableAndPayable\Entities\Client;
use DB;
use Carbon\Carbon;
class ErpController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('erp::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('erp::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('erp::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('erp::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
     public function get_regions(Request $request)
    {
        $regions = Region::whereCountryId($request->country_id)->get(['id', 'name_en','name_ar'])->toArray();

        return response()->json($regions);
    }
     public function get_areas(Request $request)
    {
        $areas = Area::whereRegionId($request->region_id)->get(['id', 'name_en','name_ar'])->toArray();

        return response()->json($areas);
    }
     public function checkcode(Request $request)
    {
        // dd($request->all());
        $data = DB::table($request->segment)->where($request->elementID,$request->code)->first();
         if($data){
            return response()->json([
            'message' => '0'
        ]);
        }
        return response()->json([
            'message' => '1'
        ]);
       
    }
     public function check_trans_number(Request $request)
    {
        // dd($request->all());
        $data = DB::table($request->segment)->where('trans_number',$request->code)->first();
         if($data){
            return response()->json([
            'message' => '0'
        ]);
        }
        return response()->json([
            'message' => '1'
        ]);
       
    }
     
    

    
}
