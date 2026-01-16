<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\City;
use Modules\Admin\Entities\Country;
use Modules\Admin\Entities\Region;
use App\Traits\StoreImageTrait;
use App\DataTables\RegionsDataTable as RegionsDataTable;
use Auth;

class RegionController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(RegionsDataTable $dataTable)
    {
        if(Auth::guard('admin')->user()->can('regions_show')){
            return $dataTable->render('admin::regions.index');
        }else{
            return view('errors.401');
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        if(Auth::guard('admin')->user()->can('regions_create')){
            $countries = Country::where('status', 1)->get();
            return view('admin::regions.create', compact('countries'));
        }else{
            return view('errors.401');
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $data = $request->except(['_token','img']);
        $data['img'] = $this->verifyAndStoreImage($request,"img",'public/uploads/regions/source','public/uploads/regions/resize200','public/uploads/regions/resize800');
        $add = new Region();
        $add->create($data);
        return redirect()->route('regions.index');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(Auth::guard('admin')->user()->can('regions_edit')){
            $region = Region::findOrFail($id);
            $countries = Country::where('status', 1)->get();
            return view('admin::regions.edit', compact('region', 'countries'));
        }else{
            return view('errors.401');
        }
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $add = Region::find($id);
        $data = $request->except(['_token','img']);
        $data['img'] = $this->verifyAndUpdateImage($add->img,$request,"img",'public/uploads/regions/source','public/uploads/regions/resize200','public/uploads/regions/resize800');
        $add->update($data);
        return redirect()->route('regions.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $region = Region::findOrFail($id);
        $this->verifyAndDeleteImage($region->img,'public/uploads/regions/source','public/uploads/regions/resize200','public/uploads/regions/resize800');
        $region->delete();
        return redirect()->back();
    }

    public function getCities(Request $request){
        $regionId = $_POST['regionId'];
        $cities = City::where('region_id', $regionId)->get();
        return response()->json(['html' => view('admin::regions.region_cities', compact('cities'))->render()]);
    }
}
