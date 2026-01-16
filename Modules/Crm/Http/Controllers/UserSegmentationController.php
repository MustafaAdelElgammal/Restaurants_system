<?php

namespace Modules\Crm\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Crm\Entities\UserSegmentation;

class UserSegmentationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $users_segmentations = UserSegmentation::orderBy('id','desc')->get();
        return view('crm::users_segmentations.index',compact('users_segmentations'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('crm::users_segmentations.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
        $data = $request->except('_token');
        $user_segmentation = UserSegmentation::create($data);
        
        return redirect()->route('users_segmentations.index');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('crm::users_segmentations.show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        $user_segmentation = UserSegmentation::findOrFail($id);
        
        return view('crm::users_segmentations.edit',compact('user_segmentation'));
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
        $user_segmentation = UserSegmentation::findOrFail($id);
        
        $data = $request->except('_token');
        $user_segmentation->update($data);
        
        return redirect()->route('users_segmentations.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try{
            $user_segmentation = UserSegmentation::find($id);
            
            if($user_segmentation->delete()){
                return redirect()->back();
            }

        }catch(\Exception $e){
            dd($e->getMessage());
        }
    }
}
