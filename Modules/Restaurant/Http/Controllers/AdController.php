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
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\Ad;
use App\Traits\StoreImageTrait;
use Modules\Restaurant\Http\Requests\CreateAdsRequest;

class AdController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(Auth::guard('admin')->user()->can('ads_show')){
            $admin = Auth::user();
            $ads = Ad::orderBy('id','desc')->get();
            return view('restaurant::ads.index',compact('ads'));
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
        if(Auth::guard('admin')->user()->can('ads_create')){
            $meals = Meal::where('status',1)->get();

            return view('restaurant::ads.create',compact('meals'));
        }else{
            return view('errors.401');
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(CreateAdsRequest $request)
    {
        $data = $request->except('_token','image');
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/ads/source','public/uploads/ads/resize200','public/uploads/ads/resize800');
        
        $ad = Ad::create($data);
        
        return redirect()->route('ads.index');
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
        if(Auth::guard('admin')->user()->can('ads_edit')){
            $meals = Meal::where('status',1)->get();
            $ads = Ad::find($id);
            
            return view('restaurant::ads.edit',compact('ads','meals'));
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
    public function update(CreateAdsRequest $request, $id)
    {
        //
        // dd($request->all);
        $ad = Ad::find($id);
        $data = $request->except('_token','image');
        $data['image'] = $this->verifyAndUpdateImage($ad->image,$request,"image",'public/uploads/ads/source','public/uploads/ads/resize200','public/uploads/ads/resize800');
        $ad->update($data);
        return redirect()->route('ads.index');

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try{
            $ad = Ad::find($id);
            $path = public_path('uploads/ads/source/' . $ad->image);
            $resize200_path = public_path('uploads/ads/resize200/' . $ad->image);
            $resize88_path = public_path('uploads/ads/resize800/' . $ad->image);
            if(file_exists($path)){
                File::delete($path);
                File::delete($resize200_path);
                File::delete($resize88_path);
            }

            if($ad->delete()){
                return redirect()->back();
            }

        }catch(\Exception $e){
            dd($e->getMessage());
        }

    }
}
