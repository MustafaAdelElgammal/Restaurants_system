<?php

namespace Modules\Restaurant\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Restaurant\Entities\SubChoice;
use Modules\Restaurant\Entities\Choice;
use Modules\Restaurant\Entities\Branch;
use Auth;
use DB;

class SubChoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(Auth::guard('admin')->user()->can('SubChoice_show')){
            $SubChoices = SubChoice::all();
            return view('restaurant::SubChoice.index',compact('SubChoices'));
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
        if(Auth::guard('admin')->user()->can('SubChoice_create')){
            $choices = Choice::where('status',1)->get();
            $branches = Branch::all();

            return view('restaurant::SubChoice.create',compact('choices','branches'));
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
        //
        $data = $request->all();

        $SubChoice = SubChoice::create($data);
        $unavaliable_branches_ids = $request->unavaliable_branches_ids;
        if($unavaliable_branches_ids != null && $unavaliable_branches_ids != ' '){
            foreach($unavaliable_branches_ids as $key=>$unavaliable_id ){
                    DB::table('unavailable_sub_choices_branches')->insert([
                                'sub_choice_id' => $SubChoice->id,
                                'branch_id' => $unavaliable_branches_ids[$key],
                                'available_date' => $request->available_date[$key]
                                ]);
                        }        
            
        }
        
        
        return redirect()->route('SubChoice.index');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('restaurant::SubChoice/show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(Auth::guard('admin')->user()->can('SubChoice_edit')){
            $SubChoice = SubChoice::findOrFail($id);
            $unavaliablechoices = DB::table('unavailable_sub_choices_branches')->where('sub_choice_id',$SubChoice->id)->get()->groupby('branch_id');
            $choices = Choice::where('status',1)->get();
            $branches = Branch::all();
            return view('restaurant::SubChoice.edit',compact('choices','SubChoice','branches','unavaliablechoices'));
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
        
        $data = $request->all();
        
        $unavaliable_branches_ids = $request->unavaliable_branches_ids;


        $SubChoice = SubChoice::findOrFail($id);
        $SubChoice->update($data);
        if($unavaliable_branches_ids != null && $unavaliable_branches_ids != ' '){
            DB::table('unavailable_sub_choices_branches')->where('sub_choice_id',$SubChoice->id)->delete();
            foreach($unavaliable_branches_ids as $key => $unavaliable_id ){
                DB::table('unavailable_sub_choices_branches')->insert([
                    'sub_choice_id' => $SubChoice->id,
                    'branch_id' => $unavaliable_branches_ids[$key],
                    'available_date' => $request->available_date[$key]

                    ]);
            }


        }
        
        return redirect()->route('SubChoice.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($ids)
    {
        //
        $ids = explode(',', $ids);
        if ($ids[0] == 'on') {
            unset($ids[0]);
        }
        foreach ($ids as $id) {
            $m = SubChoice::findOrFail($id);
            $m->delete();
        }
        return redirect()->back();
    }
}
