<?php

namespace Modules\Restaurant\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Restaurant\Entities\MenuSection;
use App\Traits\StoreImageTrait;
use Auth;

class MenuSectionController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
    */
    public function index()
    {
        if(Auth::guard('admin')->user()->can('menu_sections_show')){
            $menu_sections = MenuSection::orderBy('order_by')->get();
            
            return view('restaurant::menu_sections.index',compact('menu_sections'));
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
        if(Auth::guard('admin')->user()->can('menu_sections_create')){
            return view('restaurant::menu_sections.create');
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
        $data['slug'] = \Str::slug($request->title_en);
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/menus/source','public/uploads/menus/resize200','public/uploads/menus/resize800');
        $menu_section = MenuSection::create($data);
        return redirect()->route('menu_sections.index');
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
        if(Auth::guard('admin')->user()->can('menu_sections_edit')){
            $menu_section = MenuSection::find($id);
            
            return view('restaurant::menu_sections.edit',compact('menu_section'));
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
        
        $menu_section = MenuSection::find($id);
        $data = $request->all();
        $data['slug'] = \Str::slug($request->title_en);
        $data['image'] = $this->verifyAndUpdateImage($menu_section->image,$request,"image",'public/uploads/menus/source','public/uploads/menus/resize200','public/uploads/menus/resize800');
        
        $menu_section->update($data);
        return redirect()->route('menu_sections.index');

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try{
            $menu_section = MenuSection::find($id);
            
            if($menu_section->delete()){
                return redirect()->back();
            }

        }catch(\Exception $e){
            dd($e->getMessage());
        }

    }
}
