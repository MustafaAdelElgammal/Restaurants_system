<?php

namespace Modules\Financial\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Modules\Restaurant\Entities\Branch;
use Modules\Admin\Entities\Admin;
use Modules\Financial\Entities\ExpenseType;
use Auth;
class ExpenseTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        if(Auth::guard('admin')->user()->can('ExpenseType_show')){
            $ExpenseTypes = ExpenseType::orderby('id','desc')->paginate(10);

            return view('financial::ExpenseType.index', compact('ExpenseTypes'));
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
        if(Auth::guard('admin')->user()->can('ExpenseType_create')){
            return view('financial::ExpenseType.create');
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
        $data = $request->all();
        $ExpenseType = ExpenseType::create($data);
      
        return redirect()->route('ExpenseType.index')->with('success', 'ExpenseType created successfully.');
    }


    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('financial::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(Auth::guard('admin')->user()->can('ExpenseType_edit')){
            $ExpenseType = ExpenseType::find($id);
            return view('financial::ExpenseType.edit', compact('ExpenseType'));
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
        $data = $request->all();
        
        $ExpenseType = ExpenseType::find($id);
  
        $ExpenseType->update($data);
        
        return redirect()->route('ExpenseType.index')->with('success', 'ExpenseType updated successfully.');
    
    }


    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $ExpenseType = ExpenseType::findOrFail($id);
        $ExpenseType->delete();
        return redirect()->back();
    }
}
