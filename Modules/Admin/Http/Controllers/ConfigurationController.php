<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Configuration;
use App\Traits\StoreImageTrait;
use File;
use Image;
use Auth;

class ConfigurationController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index($lang)
    {
        //
        if(Auth::guard('admin')->user()->can('configurations_edit')){
            $con = Configuration::where('lang',$lang)->first();
            return view('admin::configuration.configuration',compact('con','lang'));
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
        return view('admin::create');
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
    public function show($lang)
    {
        $con = Configuration::where('lang',$lang)->first();
        return view('admin::configuration.configuration',compact('con','lang'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        //
        $con = Configuration::find($id);
        return view('admin::configuration.configuration',compact('con'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //dd($request->all());
        $data = $request->except(['_token','logo','icon','home_image']);
        $add = Configuration::find($id);
        $data['logo'] = $this->verifyAndUpdateImage($add->logo,$request,"photo",'public/uploads/configuration/source','public/uploads/configuration/resize200','public/uploads/configuration/resize800');
        $data['icon'] = $this->verifyAndUpdateImage($add->icon,$request,"icon",'public/uploads/configuration/source','public/uploads/configuration/resize200','public/uploads/configuration/resize800');
        $data['home_image'] = $this->verifyAndUpdateImage($add->home_image,$request,"home_image",'public/uploads/configuration/source','public/uploads/configuration/resize200','public/uploads/configuration/resize800');
        $add->update($data);
        return redirect() -> back();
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
}
