<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Testomnial;
use Auth;
use App\Traits\StoreImageTrait;

class TestomnialController extends Controller
{
    
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        //
        $testomnials = Testomnial::orderBy('order_by')->get();
        return view('admin::testomnials.index',compact('testomnials'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('admin::testomnials.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $data = $request->except(['_token','image']);
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/testomnials/source','public/uploads/testomnials/resize200','public/uploads/testomnials/resize800');
        $testomnial = new Testomnial();
        $testomnial->create($data);
        
        return redirect()->route('testomnials.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $testomnial  = Testomnial::find($id);
        return view('admin::testomnials.edit',compact('testomnial'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $testomnial = Testomnial::find($id);
        
        $data = $request->except(['_token','image']);
        
        $data['image'] = $this->verifyAndUpdateImage($testomnial->image,$request,"image",'public/uploads/testomnials/source','public/uploads/testomnials/resize200','public/uploads/testomnials/resize800');
        $testomnial->update($data);
        return redirect()->route('testomnials.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($ids)
    {
        //
        $ids = explode(',', $ids);
        if ($ids[0] == 'on') {
            unset($ids[0]);
        }
        foreach ($ids as $id) {
            $m = Testomnial::findOrFail($id);
            $this->verifyAndDeleteImage($m->image,'public/uploads/testomnials/source','public/uploads/testomnials/resize200','public/uploads/testomnials/resize800');
            $m->delete();
        }
    }
}
