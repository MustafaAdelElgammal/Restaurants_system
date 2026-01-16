<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Image;
use Auth;
use DB;
use Webp;
use File;
use Modules\Admin\Entities\Slideshow;
use Modules\Restaurant\Entities\Meal;
use App\Traits\StoreImageTrait;
use Modules\Admin\Http\Requests\CreateSlideshowRequest;

class SlideshowController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(Auth::guard('admin')->user()->can('slideshow_show')){
            $slides = Slideshow::orderBy('id','desc')->get();
            return view('admin::slideshow.index',compact('slides'));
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
        if(Auth::guard('admin')->user()->can('slideshow_create')){
            $meals = Meal::where('status',1)->get();
            return view('admin::slideshow.create',compact('meals'));
        }else{
            return view('errors.401');
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(CreateSlideshowRequest $request)
    {
        $data = $request->except('_token','image','image2');
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/slideshow/source','public/uploads/slideshow/resize200','public/uploads/slideshow/resize800');
        $data['image2'] = $this->verifyAndStoreImage($request,"image2",'public/uploads/slideshow/source','public/uploads/slideshow/resize200','public/uploads/slideshow/resize800');
        
        $slide = Slideshow::create($data);
        
        return redirect()->route('slideshow.index');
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
        if(Auth::guard('admin')->user()->can('slideshow_edit')){
            $slide = Slideshow::find($id);
            $meals = Meal::where('status',1)->get();

            return view('admin::slideshow.edit',compact('slide','meals'));    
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
    public function update(CreateSlideshowRequest $request, $id)
    {
        //
        $slide = Slideshow::find($id);
        $data = $request->except('_token','image','image2');
        $data['image'] = $this->verifyAndUpdateImage($slide->image,$request,"image",'public/uploads/slideshow/source','public/uploads/slideshow/resize200','public/uploads/slideshow/resize800');
        $data['image2'] = $this->verifyAndUpdateImage($slide->image2,$request,"image2",'public/uploads/slideshow/source','public/uploads/slideshow/resize200','public/uploads/slideshow/resize800');
        
        $slide->update($data);
        return redirect()->route('slideshow.index');

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try{
            $slide = Slideshow::find($id);
            $path = public_path('uploads/slideshow/source/' . $slide->image);
            $resize200_path = public_path('uploads/slideshow/resize200/' . $slide->image);
            $resize88_path = public_path('uploads/slideshow/resize800/' . $slide->image);
            if(file_exists($path)){
                File::delete($path);
                File::delete($resize200_path);
                File::delete($resize88_path);
            }

            if($slide->delete()){
                return redirect()->back();
            }

        }catch(\Exception $e){
            dd($e->getMessage());
        }

    }
}
