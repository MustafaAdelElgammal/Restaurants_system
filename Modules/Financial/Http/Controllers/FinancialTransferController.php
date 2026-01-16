<?php

namespace Modules\Financial\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Modules\Restaurant\Entities\Branch;
use Modules\Admin\Entities\Admin;
use Modules\Financial\Entities\FinancialTransfer;
use Auth;
class FinancialTransferController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        if(Auth::guard('admin')->user()->can('FinancialTransfer_show')){
            $branches = Branch::all();
            $Admins = Admin::where('active',1)->get();

            $FinancialTransfers = FinancialTransfer::orderby('id','desc');
            
            if(isset($request->date_from) && $request->date_from != '' && $request->date_from != null && isset($request->date_to) && $request->date_to != '' && $request->date_to != null){
                $FinancialTransfers->whereBetween('created_at',[$request->date_from,$request->date_to]);
            }
            if($request->admin_id != null){
                $FinancialTransfers->where('admin_id' , $request->admin_id );
            }
            
            if($request->to_admin_id != null){
                $FinancialTransfers->where('to_admin_id' , $request->to_admin_id );
            }
            
            if($request->status != null){
                $FinancialTransfers->where('status' , $request->status );
            }
            $FinancialTransfers = $FinancialTransfers->paginate(10);
            return view('financial::FinancialTransfer.index', compact('branches', 'FinancialTransfers','Admins'));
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
        if(Auth::guard('admin')->user()->can('FinancialTransfer_create')){
   
            return view('financial::FinancialTransfer.create', compact('Admins','Branches'));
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
        $admin = Admin::find($data['admin_id']);
     
        
        $FinancialTransfer = FinancialTransfer::create($data);
      
        return redirect()->route('FinancialTransfer.index')->with('success', 'FinancialTransfer created successfully.');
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
        if(Auth::guard('admin')->user()->can('FinancialTransfer_edit')){
            $FinancialTransfer = FinancialTransfer::find($id);
            
            return view('financial::FinancialTransfer.edit', compact('FinancialTransfer', 'Admins','Branches'));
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
        
        $FinancialTransfer = FinancialTransfer::find($id);
        
        $FinancialTransfer->update($data);
        
        return redirect()->route('FinancialTransfer.index')->with('success', 'FinancialTransfer updated successfully.');
    
    }


    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $FinancialTransfer = FinancialTransfer::findOrFail($id);
        $FinancialTransfer->delete();
        return redirect()->back();
    }
}
