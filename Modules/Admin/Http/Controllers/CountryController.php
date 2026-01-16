<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Country;
use App\Traits\StoreImageTrait;
use File;
use Auth;
use Image;
use Modules\Admin\Entities\Region;

class CountryController extends Controller
{
    use StoreImageTrait;

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $countries = Country::all();
        return view('admin::countries.index', compact('countries'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('admin::countries.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $data = $request->except(['_token','image']);
        $data['img'] = $this->verifyAndStoreImage($request,"image",'public/uploads/countries/source','public/uploads/countries/resize200','public/uploads/countries/resize800');
        $add = new Country();
        $add->create($data);
        return redirect()->route('countries.index');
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
        $country = Country::findOrFail($id);
        return view('admin::countries.edit', compact('country'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $add = Country::find($id);
        $data = $request->except(['_token','image']);
        $data['img'] = $this->verifyAndUpdateImage($add->img,$request,"image",'public/uploads/countries/source','public/uploads/countries/resize200','public/uploads/countries/resize800');
        $add->update($data);
        return redirect()->route('countries.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $country = Country::findOrFail($id);
        $this->verifyAndDeleteImage($country->img,'public/uploads/countries/source','public/uploads/countries/resize200','public/uploads/countries/resize800');
        $country->delete();
        return redirect()->back();
    }

    public function getRegions(Request $request){
        $countryId = $_POST['countryId'];
        $regions = Region::where('country_id', $countryId)->get();
        return response()->json(['html' => view('admin::countries.country_regions', compact('regions'))->render()]);
    }

}
