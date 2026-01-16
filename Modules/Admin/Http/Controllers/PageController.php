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
use Modules\Admin\Entities\Page;
use App\Traits\StoreImageTrait;
use Modules\Admin\Http\Requests\CreatePageRequest;

class PageController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(Auth::guard('admin')->user()->can('pages_show')){
            $pages = Page::orderBy('id','desc')->get();
            return view('admin::pages.index',compact('pages'));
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
        if(Auth::guard('admin')->user()->can('pages_create')){
            return view('admin::pages.create');
        }else{
            return view('errors.401');
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(CreatePageRequest $request)
    {
        $data = $request->except('_token','image');
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/pages/source','public/uploads/pages/resize200','public/uploads/pages/resize800');
        
        $page = Page::create($data);
        
        return redirect()->route('pages.index');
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
        if(Auth::guard('admin')->user()->can('pages_edit')){
            $page = Page::find($id);
            return view('admin::pages.edit',compact('page'));    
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
    public function update(CreatePageRequest $request, $id)
    {
        //
        $page = Page::find($id);
        $data = $request->except('_token','image');
        $data['image'] = $this->verifyAndUpdateImage($page->image,$request,"image",'public/uploads/pages/source','public/uploads/pages/resize200','public/uploads/pages/resize800');
        $page->update($data);
        return redirect()->route('pages.index');

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try{
            $page = Page::find($id);
            $path = public_path('uploads/pages/source/' . $page->image);
            $resize200_path = public_path('uploads/pages/resize200/' . $page->image);
            $resize88_path = public_path('uploads/pages/resize800/' . $page->image);
            if(file_exists($path)){
                File::delete($path);
                File::delete($resize200_path);
                File::delete($resize88_path);
            }

            if($page->delete()){
                return redirect()->back();
            }

        }catch(\Exception $e){
            dd($e->getMessage());
        }

    }
}
