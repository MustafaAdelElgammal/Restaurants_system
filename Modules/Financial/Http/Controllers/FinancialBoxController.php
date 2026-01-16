<?php

namespace Modules\Financial\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Modules\Restaurant\Entities\Branch;
use Modules\Admin\Entities\Admin;
use Modules\Financial\Entities\Atm;
use Modules\Financial\Entities\FinancialBox;
use Modules\Financial\Entities\FinancialOperation;
use Modules\Financial\Entities\FinancialTransfer;
use Auth;
class FinancialBoxController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
     public function FinancialBoxTransfer(Request $request , $id){
         
         $FinancialBox = FinancialBox::find($id);
         $FromFinancialTransfers = FinancialTransfer::where('financal_box_id',$FinancialBox->id)->paginate(25);
         $ToFinancialTransfers = FinancialTransfer::where('to_financal_box_id',$FinancialBox->id)->paginate(25);
         
        return view('financial::FinancialBox.Transfer', compact('FromFinancialTransfers','ToFinancialTransfers', 'FinancialBox'));

     }
     public function FinancialBoxOperation(Request $request , $id){
         
         $FinancialBox = FinancialBox::find($id);
         $FinancialOperationsIncomes = FinancialOperation::where('financal_box_id' , $FinancialBox->id)->where('type','income')->paginate(25);
         $FinancialOperationsOutcomes = FinancialOperation::where('financal_box_id' , $FinancialBox->id)->where('type','outcome')->paginate(25);
         

        return view('financial::FinancialBox.Operation', compact('FinancialOperationsIncomes','FinancialOperationsOutcomes', 'FinancialBox'));
     }
     public function addbalance(Request $request){
         
        $admin = Auth::guard('admin')->user();
        
        $FinancialBox = FinancialBox::find($request->id);
        $FinancialBox->balance += $request->balance;
        $FinancialBox->save();
        
        $FinancialOperation = FinancialOperation::create([
                'operation_id'=> $FinancialBox->id,
                'operation_type' =>'box',
                'payment_type' =>'cash',
                'type' =>'income',
                'value'=>$request->balance,
                'balance' =>$FinancialBox->balance,
                'admin_id'=>$admin->id,
                'financal_box_id'=>$FinancialBox->id
                
                ]);

        return redirect()->back();
     }
    public function index(Request $request)
    {
        if(Auth::guard('admin')->user()->can('FinancialBox_show')){
            $branches = Branch::all();
            $Admins = Admin::where('active',1)->get();
            $FinancialBoxs = FinancialBox::orderby('id','desc');
            if($request->branch_id){
                $FinancialBoxs->where('branch_id',$request->branch_id);
            }
            if(isset($request->date_from) && $request->date_from != '' && $request->date_from != null && isset($request->date_to) && $request->date_to != '' && $request->date_to != null){
                $FinancialBoxs->whereBetween('created_at',[$request->date_from,$request->date_to]);
            }
            if($request->admin_id != null){
                $FinancialBoxs->where('admin_id' , $request->admin_id );
            }
            if($request->type != null){
                $FinancialBoxs->where('type' , $request->type );
            }
            $FinancialBoxs = $FinancialBoxs->paginate(10);

            return view('financial::FinancialBox.index', compact('branches', 'FinancialBoxs','Admins'));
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
        if(Auth::guard('admin')->user()->can('FinancialBox_create')){
            $Branches = Branch::where('status',1)->get();
            $Admins = Admin::where('active',1)->get();
            $Atms = Atm::where('status',1)->get();
            return view('financial::FinancialBox.create', compact('Admins','Branches','Atms'));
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
        
        if($request->type == "admin"){
            $admin = Admin::find($data['admin_id']);
            $data['admin_name'] = $admin->name;
            $data['admin_id'] = $data['admin_id'];
        }elseif($request->type == "atm"){
            $atm = Atm::find($data['atm_id']);
            $data['admin_name'] = $atm->bank;
            $data['admin_id'] = $data['atm_id'];
        }
        $data['balance'] = 0;
        
        $FinancialBox = FinancialBox::create($data);
      
        return redirect()->route('FinancialBox.index')->with('success', 'FinancialBox created successfully.');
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
        if(Auth::guard('admin')->user()->can('FinancialBox_edit')){
            $FinancialBox = FinancialBox::find($id);
            $Branches = Branch::where('status',1)->get();
            $Admins = Admin::where('active',1)->get();
            $Atms = Atm::where('status',1)->get();

            return view('financial::FinancialBox.edit', compact('FinancialBox', 'Admins','Branches','Atms'));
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
        
        $FinancialBox = FinancialBox::find($id);
        
        if($request->type == "admin"){
            $admin = Admin::find($data['admin_id']);
            $data['admin_name'] = $admin->name;
            $data['admin_id'] = $data['admin_id'];
        }elseif($request->type == "atm"){
            $atm = Atm::find($data['atm_id']);
            $data['admin_name'] = $atm->bank;
            $data['admin_id'] = $data['atm_id'];
        }
        // if($request->admin_id != null){
            
        //     $admin = Admin::find($data['admin_id']);
        //     $data['admin_name'] = $admin->name;
        // }
        
        $FinancialBox->update($data);
        
        return redirect()->route('FinancialBox.index')->with('success', 'FinancialBox updated successfully.');
    
    }


    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $FinancialBox = FinancialBox::findOrFail($id);
        $FinancialBox->delete();
        return redirect()->back();
    }
}
