<?php

namespace Modules\Financial\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Modules\Restaurant\Entities\Branch;
use Modules\Admin\Entities\Admin;
use Modules\Financial\Entities\FinancialOperation;

use Modules\Financial\Entities\FinancialBox;
use Auth;
class FinancialOperationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        if(Auth::guard('admin')->user()->can('FinancialOperation_show')){
            // $branches = Branch::where('status',1)->get();
            $Admins = Admin::where('active',1)->get();
            $FinancialBoxs = FinancialBox::where('status',1)->get();
            $FinancialOperations = FinancialOperation::orderby('id','desc');
            
            if($request->branch_id){
                $FinancialOperations->where('branch_id',$request->branch_id);
            }
            if(isset($request->date_from) && $request->date_from != '' && $request->date_from != null && isset($request->date_to) && $request->date_to != '' && $request->date_to != null){
                $FinancialOperations->whereBetween('created_at',[$request->date_from,$request->date_to]);
            }
            if($request->admin_id != null){
                $FinancialOperations->where('admin_id' , $request->admin_id );
            }
            if($request->financal_box_id != null){
                $FinancialOperations->where('financal_box_id' , $request->financal_box_id );
            }
            if($request->operation_type != null){
                $FinancialOperations->where('operation_type' , $request->operation_type );
            }
            $FinancialOperations = $FinancialOperations->paginate(10);

            return view('financial::FinancialOperation.index', compact('Admins','FinancialBoxs' ,'FinancialOperations'));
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
        if(Auth::guard('admin')->user()->can('FinancialOperation_create')){
   
            return view('financial::FinancialOperation.create', compact('Admins','Branches'));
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
     
        
        $FinancialOperation = FinancialOperation::create($data);
      
        return redirect()->route('FinancialOperation.index')->with('success', 'FinancialOperation created successfully.');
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
        if(Auth::guard('admin')->user()->can('FinancialOperation_edit')){
            $FinancialOperation = FinancialOperation::find($id);
            
            return view('financial::FinancialOperation.edit', compact('FinancialOperation', 'Admins','Branches'));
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
        
        $FinancialOperation = FinancialOperation::find($id);
        
        $FinancialOperation->update($data);
        
        return redirect()->route('FinancialOperation.index')->with('success', 'FinancialOperation updated successfully.');
    
    }


    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $FinancialOperation = FinancialOperation::findOrFail($id);
        $FinancialOperation->delete();
        return redirect()->back();
    }
}
