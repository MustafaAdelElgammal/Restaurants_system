<?php

namespace Modules\Restaurant\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Restaurant\Entities\SubChoice;
use Modules\Restaurant\Entities\Choice;
use Auth;

class ChoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(Auth::guard('admin')->user()->can('choices_show')){
            $choices = Choice::all();
            return view('restaurant::choices.index',compact('choices'));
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
        if(Auth::guard('admin')->user()->can('choices_create')){
            return view('restaurant::choices.create');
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
        //dd($request->all());
        $data = $request->all();

        $choice = Choice::create($data);
        
        // $choice_data = $request->except('_token','titles_ar','titles_en','prices','sub_choices_status');

        // $choice = Choice::create($choice_data);
        
        // $titles_ar = $request->titles_ar;
        // $titles_en = $request->titles_en;
        // $prices = $request->prices;
        // $sub_choices_status = $request->sub_choices_status;
        
        // if($titles_ar != null && count($titles_ar) > 0 && $titles_en != null && count($titles_en) > 0 && $prices != null && count($prices) > 0 && $sub_choices_status != null && count($sub_choices_status) > 0){
        //     foreach($titles_ar as $key => $title_ar){
        //         $choice_delivery = SubChoice::create([
        //             'choice_id' => $choice->id,
        //             'title_ar' => $title_ar,
        //             'title_en' => $titles_en[$key],
        //             'price' => $prices[$key],
        //             'status' => $sub_choices_status[$key]
        //         ]);
        //     }
        // }
        return redirect()->route('choices.index');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('restaurant::choices/show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(Auth::guard('admin')->user()->can('choices_edit')){
            $choice = Choice::with('getSubChoice')->findOrFail($id);
            //dd($choice->getDeliveryPlaces);
            return view('restaurant::choices.edit',compact('choice'));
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
        
        $choice_data = $request->all();

        $choice = Choice::findOrFail($id);
        $choice->update($choice_data);
        // $choice_data = $request->except('_token','old_sub_choices_id','old_titles_ar','old_titles_en','old_prices','old_sub_choices_status');

        // $choice = Choice::findOrFail($id);
        // $choice->update($choice_data);
        
        // $old_sub_choices_id = $request->old_sub_choices_id;
        // $old_titles_ar = $request->old_titles_ar;
        // $old_titles_en = $request->old_titles_en;
        // $old_prices = $request->old_prices;
        // $old_sub_choices_status = $request->old_sub_choices_status;
        
        // if($old_sub_choices_id != null && count($old_sub_choices_id) > 0){
        //     foreach($old_sub_choices_id as $key => $choice_id){
        //         $old_sub_choice = SubChoice::find($choice_id);
        //         $old_sub_choice->update([
        //             'title_ar' => $old_titles_ar[$key],
        //             'title_en' => $old_titles_en[$key],
        //             'price' => $old_prices[$key],
        //             'status' => $old_sub_choices_status[$key]
        //         ]);
        //     }
        // }
        // $titles_ar = $request->titles_ar;
        // $titles_en = $request->titles_en;
        // $prices = $request->prices;
        // $sub_choices_status = $request->sub_choices_status;
        
        // if($titles_ar != null && count($titles_ar) > 0 && $titles_en != null && count($titles_en) > 0 && $prices != null && count($prices) > 0 && $sub_choices_status != null && count($sub_choices_status) > 0){
        //     foreach($titles_ar as $key => $title_ar){
        //         $sub_choice = SubChoice::create([
        //             'choice_id' => $choice->id,
        //             'title_ar' => $title_ar,
        //             'title_en' => $titles_en[$key],
        //             'price' => $prices[$key],
        //             'status' => $sub_choices_status[$key]
        //         ]);
        //     }
        // }
        return redirect()->route('choices.index');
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
            $m = Choice::findOrFail($id);
            $m->delete();
        }
        return redirect()->back();
    }
}
