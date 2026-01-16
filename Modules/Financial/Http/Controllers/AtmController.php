<?php

namespace Modules\Financial\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Modules\Restaurant\Entities\Branch;
use Modules\Financial\Entities\Atm;
use Auth;
class AtmController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        if(Auth::guard('admin')->user()->can('Atm_show')){
            $branches = Branch::all();
            $Atms = Atm::orderby('id','desc');
            if($request->branch_id){
                $Atms->where('branch_id',$request->branch_id);
            }
            $Atms = $Atms->paginate(10);

            return view('financial::Atm.index', compact('branches', 'Atms'));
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
        if(Auth::guard('admin')->user()->can('Atm_create')){
            $Branches = Branch::get();
            return view('financial::Atm.create', compact('Branches'));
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
        
        $Atm = Atm::create($data);
      
        return redirect()->route('Atm.index')->with('success', 'Atm created successfully.');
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
        if(Auth::guard('admin')->user()->can('Atm_edit')){
            $Atm = Atm::find($id);
            $Branches =Branch::where('status',1)->get();
    
            return view('financial::Atm.edit', compact('Atm', 'Branches'));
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
        
        $Atm = Atm::find($id);
        
        $Atm->update($data);
        
        return redirect()->route('Atm.index')->with('success', 'Atm updated successfully.');
    
    }


    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $Atm = Atm::findOrFail($id);
        $Atm->delete();
        return redirect()->back();
    }
}
