<?php

namespace Modules\Restaurant\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Image;
use Auth;
use DB;
use Webp;
use File;
use Modules\Restaurant\Entities\Service;
use App\Traits\StoreImageTrait;
use Modules\Restaurant\Http\Requests\CreateServiceRequest;

class ServiceController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(Auth::guard('admin')->user()->can('services_show')){
            $admin = Auth::user();
            $services = Service::orderBy('id','desc')->get();
            return view('restaurant::services.index',compact('services'));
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
        if(Auth::guard('admin')->user()->can('services_create')){
            return view('restaurant::services.create');
        }else{
            return view('errors.401');
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(CreateServiceRequest $request)
    {
        $data = $request->except('_token','image');
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/services/source','public/uploads/services/resize200','public/uploads/services/resize800');
        
        $ad = Service::create($data);
        
        return redirect()->route('services.index');
    }


    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('restaurant::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(Auth::guard('admin')->user()->can('services_edit')){
            $service = Service::find($id);
            return view('restaurant::services.edit',compact('service'));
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
    public function update(CreateServiceRequest $request, $id)
    {
        //
        $service = Service::find($id);
        $data = $request->except('_token','image');
        $data['image'] = $this->verifyAndUpdateImage($service->image,$request,"image",'public/uploads/services/source','public/uploads/services/resize200','public/uploads/services/resize800');
        $service->update($data);
        return redirect()->route('services.index');

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try{
            $service = Service::find($id);
            $path = public_path('uploads/services/source/' . $service->image);
            $resize200_path = public_path('uploads/services/resize200/' . $service->image);
            $resize88_path = public_path('uploads/services/resize800/' . $service->image);
            if(file_exists($path)){
                File::delete($path);
                File::delete($resize200_path);
                File::delete($resize88_path);
            }

            if($service->delete()){
                return redirect()->back();
            }

        }catch(\Exception $e){
            dd($e->getMessage());
        }

    }
}
