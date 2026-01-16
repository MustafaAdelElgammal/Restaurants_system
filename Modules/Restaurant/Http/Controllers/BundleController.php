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
use Modules\Restaurant\Entities\Bundle;
use App\Traits\StoreImageTrait;

class BundleController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(Auth::guard('admin')->user()->can('Bundle_show')){
            $admin = Auth::user();
            $Bundles = Bundle::orderBy('id','desc')->get();
            return view('restaurant::Bundle.index',compact('Bundles'));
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
        if(Auth::guard('admin')->user()->can('Bundle_create')){
            return view('restaurant::Bundle.create');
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
        $data = $request->except('_token','image');
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/Bundles/source','public/uploads/Bundles/resize200','public/uploads/Bundles/resize800');
        
        $ad = Bundle::create($data);
        
        return redirect()->route('Bundle.index');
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
        if(Auth::guard('admin')->user()->can('Bundle_edit')){
            $Bundle = Bundle::find($id);
            return view('restaurant::Bundle.edit',compact('Bundle'));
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
        //
        $Bundle = Bundle::find($id);
        $data = $request->except('_token','image');
        $data['image'] = $this->verifyAndUpdateImage($Bundle->image,$request,"image",'public/uploads/Bundles/source','public/uploads/Bundles/resize200','public/uploads/Bundles/resize800');
        $Bundle->update($data);
        return redirect()->route('Bundle.index');

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try{
            $Bundle = Bundle::find($id);
            $path = public_path('uploads/Bundle/source/' . $Bundle->image);
            
            if(file_exists($path)){
                File::delete($path);
            }

            if($Bundle->delete()){
                return redirect()->back();
            }

        }catch(\Exception $e){
            dd($e->getMessage());
        }

    }
}
