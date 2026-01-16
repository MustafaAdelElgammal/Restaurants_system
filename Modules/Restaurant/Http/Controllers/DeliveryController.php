<?php

namespace Modules\Restaurant\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Restaurant\Entities\Delivery;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Entities\DeliveryBalanceOperation;
use App\Traits\StoreImageTrait;
use Hash;
use DB;
use File;
use Image;
use Auth;
use Carbon\Carbon;

class DeliveryController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */

    public function index()
    {
        if(Auth::guard('admin')->user()->can('delivery_show')){
            $delivery = Delivery::all();
            return view('restaurant::delivery.index', compact('delivery'));
        }else{
            return view('errors.401');
        }
    }
    
    public function delivery_balance_operations(Request $request)
    {
        $deliveries = Delivery::all();
        $balanceOperationsQuery = DeliveryBalanceOperation::with('getDelivery');
        
        if($request->has('delivery_id') && $request->delivery_id != null && $request->delivery_id != ''){
            $balanceOperationsQuery->where('delivery_id',$request->delivery_id);
        }
        
        if($request->has('status') && $request->status != null && $request->status != ''){
            $balanceOperationsQuery->where('status',$request->status);
        }
        
        if($request->has('date_from') && $request->date_from != null && $request->date_from != ''){
            $balanceOperationsQuery->where('created_at','>=',$request->date_from);
        }
        
        if($request->has('date_to') && $request->date_to != null && $request->date_to != ''){
            $balanceOperationsQuery->where('created_at','<',date('Y-m-d',strtotime($request->date_from.' +1 days')));
        }
        
        $balance_operations = $balanceOperationsQuery->get();
        
        return view('restaurant::delivery.balance_operations',compact('deliveries','balance_operations'));
    }
    
    public function delivery_balance_withdrawal(Request $request)
    {
        //dd($request->all());
        $delivery = Delivery::find($request->delivery_id);
        
        $balance_operation = DeliveryBalanceOperation::create([
            'delivery_id' => $delivery->id,
            'amount' => $delivery->balance,
            'causer' => 'withdrawal',
            'status' => 'outcome',
            'causer_id' => $request->admin_id,
            'balance' => $delivery->balance,
        ]);
        $delivery->balance = 0;
        $delivery->save();
        
        return redirect()->back();
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        if(Auth::guard('admin')->user()->can('delivery_create')){
            $branches = Branch::all();
            return view('restaurant::delivery.create', compact('branches'));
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
        $data = $request->except(['_token', 'password','image','id_image']);
        $delivery = new Delivery;
        $data['password'] = Hash::make($request->password);
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/delivery/source','public/uploads/delivery/resize200','public/uploads/delivery/resize800');
        $data['id_image'] = $this->verifyAndStoreImage($request,"id_image",'public/uploads/delivery/source','public/uploads/delivery/resize200','public/uploads/delivery/resize800');
        $delivery->create($data);

        return redirect()->route('delivery.index');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('restaurant::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(Auth::guard('admin')->user()->can('delivery_edit')){
            $delivery = Delivery::find($id);
            $branches = Branch::all();
            
            return view('restaurant::delivery.edit', compact('delivery', 'branches'));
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
        $data = $request->except(['_token', 'password','image','id_image']);
        //dd($data);
        if ($request->password != null && $request->password != '') {
            $data['password'] = Hash::make($request->password);
        }
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/delivery/source','public/uploads/delivery/resize200','public/uploads/delivery/resize800');
        $data['id_image'] = $this->verifyAndStoreImage($request,"id_image",'public/uploads/delivery/source','public/uploads/delivery/resize200','public/uploads/delivery/resize800');
        
        $delivery = Delivery::find($id);
        $delivery->update($data);
        
        return redirect()->route('delivery.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $delivery = Delivery::find($id);
        
        $path = public_path('uploads/delivery/source/' . $delivery->image);
        $resize200_path = public_path('uploads/delivery/resize200/' . $delivery->image);
        $resize88_path = public_path('uploads/delivery/resize800/' . $delivery->image);
        
        if(file_exists($path)){
            File::delete($path);
            File::delete($resize200_path);
            File::delete($resize88_path);
        }
        
        $path = public_path('uploads/delivery/source/' . $delivery->id_image);
        $resize200_path = public_path('uploads/delivery/resize200/' . $delivery->id_image);
        $resize88_path = public_path('uploads/delivery/resize800/' . $delivery->id_image);
        
        if(file_exists($path)){
            File::delete($path);
            File::delete($resize200_path);
            File::delete($resize88_path);
        }

        if($delivery->delete()){
            return redirect()->back();
        }

        return redirect()->back();
    }
}
