<?php

namespace Modules\Financial\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Modules\Restaurant\Entities\Branch;
use Modules\Admin\Entities\Admin;
use Modules\Financial\Entities\Expenses;
use Modules\Financial\Entities\ExpenseType;
use Modules\Financial\Entities\FinancialOperation;
use Modules\Financial\Entities\FinancialBox;
use Auth;
use App\Traits\StoreImageTrait;

class ExpensesController extends Controller
{
    use StoreImageTrait;

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        if(Auth::guard('admin')->user()->can('Expenses_show')){
            $branches = Branch::where('status',1)->get();
            $Admins = Admin::where('active',1)->get();
             $ExpenseTypes = ExpenseType::where('status',1)->get();
            $Expenses = Expenses::orderby('id','desc');
            if($request->branch_id != null){
                $Expenses->where('branch_id' , $request->branch_id );
            }
            if($request->admin_id != null){
                $Expenses->where('admin_id' , $request->admin_id );
            }
            
            if($request->expense_type_id != null){
                $Expenses->where('expense_type_id' , $request->expense_type_id );
            }
            if($request->type != null){
                $Expenses->where('type' , $request->type );
            }
            if(isset($request->date_from) && $request->date_from != '' && $request->date_from != null && isset($request->date_to) && $request->date_to != '' && $request->date_to != null){
                $Expenses->whereBetween('created_at',[$request->date_from,$request->date_to]);
            }
            $Expenses = $Expenses->paginate(10);

            return view('financial::Expenses.index', compact('Expenses','branches','Admins','ExpenseTypes'));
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
        if(Auth::guard('admin')->user()->can('Expenses_create')){
            $ExpenseTypes = ExpenseType::where('status',1)->get();
            $Branches = Branch::where('status',1)->get();

            return view('financial::Expenses.create',compact('ExpenseTypes','Branches'));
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
        $data = $request->except('_token','image');
        $admin = Auth::guard('admin')->user();
        $FinancialBox = FinancialBox::where('admin_id',$admin->id)->first();
        if($FinancialBox->balance >= $request->amount){
            
            $FinancialBox->balance -= $request->amount;
            $FinancialBox->save();
            
            $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/Expenses/source','public/uploads/Expenses/resize200','public/uploads/Expenses/resize800');
            $data['admin_id'] = $admin->id;
            $Expenses = Expenses::create($data);
            $FinancialOperation = FinancialOperation::create([
                'operation_id'=> $Expenses->id,
                'operation_type' =>'expenses',
                'payment_type' =>'cash',
                'type' =>'outcome',
                // 'type' =>$Expenses->type,
                'value'=>$Expenses->amount,
                'balance' =>$FinancialBox->balance,
                'admin_id'=>$admin->id,
                'financal_box_id'=>$FinancialBox->id
                
                ]);
            return redirect()->route('Expenses.index')->with('success', 'Expenses created successfully.');
        }else{
            return redirect()->route('Expenses.index')->with('success', 'Balance less than requests.');
            
        }        
      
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
        if(Auth::guard('admin')->user()->can('Expenses_edit')){
            $ExpenseTypes = ExpenseType::where('status',1)->get();
            $Expenses = Expenses::find($id);
            $Branches = Branch::where('status',1)->get();

            return view('financial::Expenses.edit', compact('Expenses','ExpenseTypes','Branches'));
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
        $data = $request->except('_token','image');;
        
        $Expenses = Expenses::find($id);
  
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/Expenses/source','public/uploads/Expenses/resize200','public/uploads/Expenses/resize800');
        $Expenses->update($data);
        
        return redirect()->route('Expenses.index')->with('success', 'Expenses updated successfully.');
    
    }


    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $Expenses = Expenses::findOrFail($id);
        $Expenses->delete();
        return redirect()->back();
    }
}
