<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\AboutStructure;
use Auth;
use App\Traits\StoreImageTrait;

class AboutStructureController extends Controller
{

    use StoreImageTrait;
   
    public function index()
    {
        //
        $abouts = AboutStructure::orderBy('order_by')->get();
        return view('admin::about_structure.about_structure',compact('abouts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('admin::about_structure.create_about_structure');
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
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/abouts/source','public/uploads/abouts/resize200','public/uploads/abouts/resize800');

        $about = new AboutStructure();
        $about->create($data);
        
        return redirect()->route('about_structure.index');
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
        $about = AboutStructure::find($id);
        return view('admin::about_structure.edit_about_structure',compact('about'));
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
        $about = AboutStructure::find($id);
        
        $data = $request->except(['_token','image']);
        $data['image'] = $this->verifyAndUpdateImage($about->image,$request,"image",'public/uploads/abouts/source','public/uploads/abouts/resize200','public/uploads/abouts/resize800');
        $about->update($data);
        return redirect()->route('about_structure.index');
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
            $m = AboutStructure::findOrFail($id);
            $this->verifyAndDeleteImage($m->image,'uploads/abouts/source','uploads/abouts/resize200','uploads/abouts/resize800');
            $m->delete();
        }
    }
}
