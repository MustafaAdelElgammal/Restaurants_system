<?php

namespace Modules\Restaurant\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Restaurant\Entities\Size;
use App\Traits\StoreImageTrait;
use Auth;

class SizeController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
    */
    public function index()
    {
        if(Auth::guard('admin')->user()->can('sizes_show')){
            $sizes = Size::orderBy('order_by')->get();
            
            return view('restaurant::sizes.index',compact('sizes'));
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
        if(Auth::guard('admin')->user()->can('sizes_create')){
            return view('restaurant::sizes.create');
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
        
        $data = $request->except('_token');
        $size = Size::create($data);
        return redirect()->route('sizes.index');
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
        if(Auth::guard('admin')->user()->can('sizes_edit')){
            $size = Size::find($id);
            
            return view('restaurant::sizes.edit',compact('size'));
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
        
        $size = Size::find($id);
        $data = $request->all();
        $size->update($data);
        return redirect()->route('sizes.index');

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try{
            $size = Size::find($id);
            
            if($size->delete()){
                return redirect()->back();
            }

        }catch(\Exception $e){
            dd($e->getMessage());
        }

    }
}
