<?php

namespace Modules\Store\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Store\Entities\ReceiveItem;
use Modules\Store\Entities\ReceiveItemDetail;
use Modules\Erp\Entities\AccTransactionType;
use Modules\Erp\Entities\Company;
use Modules\Erp\Entities\Branch;
use Modules\Store\Entities\Brand;
use Modules\Store\Entities\BrandCategory;
use Modules\Store\Entities\ProductCategory;
use Modules\Store\Entities\ProductSubCategory;
use Modules\Store\Entities\SubSubCategory;
use Modules\Store\Entities\Product;
use Modules\ReceivableAndPayable\Entities\Client;
use Modules\Store\Entities\Unit;
use Modules\Store\Entities\Store;
use Modules\Store\Entities\UsedOrderPurchase;
use Modules\ReceivableAndPayable\Entities\StTransHead;
use Modules\ReceivableAndPayable\Entities\StTransDetail;
use Modules\Store\Entities\PurchaseOrderFile;
use Modules\Erp\Entities\AccCurrency;
use Modules\Hr\Entities\Employee;
use Modules\Erp\Entities\AccAccount;
use Modules\Erp\Entities\AccTransactionHead;
use Modules\Erp\Entities\AccTransactionDetail;
use Modules\ReceivableAndPayable\Http\Controllers\StTransHeadController;
use Modules\ReceivableAndPayable\Entities\AccBank;

use DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ReceiveItemController extends Controller
{
      public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware(['permission:show_receive_item|add_receive_item|update_receive_item|delete_receive_item']);

              
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        if(!auth('admin')->user()->can('show_receive_item')){
            return redirect()->back();
        }
        $stores = Store::where('status',1)->get(['id','code','name_en','name_ar']);
        $parties=[];
        if($request->fromorto){
             switch ($request->fromorto) {
        case 'vendor':
            $model = \Modules\ReceivableAndPayable\Entities\Client::query();
            $class = 'Modules\\ReceivableAndPayable\\Entities\\Client';
            break;

        case 'client':
            $model = \Modules\ReceivableAndPayable\Entities\Client::query();
            $class = 'Modules\\ReceivableAndPayable\\Entities\\Client';
            break;

        case 'store':
            $model = \Modules\store\Entities\Store::query();
            $class = 'Modules\\store\\Entities\\Store';
            break;

        case 'employee':
            $model = \Modules\Hr\Entities\Employee::query();
            $class = 'App\\Hr\\Entities\\Employee';
            break;

      
        }
           $parties = $model->when(in_array($request->fromorto,['vendor','client']),function($q)use($request){
            $q->where('type',$request->fromorto);
        })->
        select('id', 'code', 'name_ar', 'name_en')
        ->addSelect(DB::raw("'" . $class . "' as type"))
        ->get();
        }
        $receive_items = StTransHead::whereIN('trans_type',['return_item','purchase_order','receive_item'])->
              when(request()->input('date_from'),function($query){$query->where('date','>=',Carbon::parse(request()->input('date_from')));})
            ->when(request()->input('date_to'),function($query){$query->where('date','<=',Carbon::parse(request()->input('date_to')));})
            ->when(request()->input('fromorto'),function($query){$query->where('client_type',request()->input('fromorto'));})
            ->when(request()->input('party_id'),function($query){$query->where('client_id',explode(',',request()->input('party_id')[0]));})
            ->when(request()->input('store_id'),function($query){$query->where('store_id',request()->input('store_id'));})
            
            ->orderBy('date','desc')
            ->orderByRaw('CAST(invoice_number AS UNSIGNED) DESC')
            ->get();
            session()->put('date_from',request()->input('date_from'));
            session()->put('date_to',request()->input('date_to'));
            session()->put('fromorto',request()->input('fromorto'));
            session()->put('party_id',request()->input('party_id'));
            session()->put('store_id',request()->input('store_id'));
        return view('store::receive_items.index',compact('receive_items','stores','parties'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
         if(!auth('admin')->user()->can('add_receive_item')){
            return redirect()->back();
        }
        $companies=Company::where('status',1)->get();
        $branches=Branch::where('status',1)->get();
        $brands=Brand::where('type','product')->where('status',1)->get();
        $products=Product::where('status',1)->where('type','!=','service')->get();
        $vendors=Client::where('status',1)->where('type',"Vendor")->get(['id','code','name_en','name_ar']);
        $clients=Client::where('status',1)->where('type',"Client")->get(['id','code','name_en','name_ar']);
        $employees=Employee::where('status',1)->get(['id','code','name_en','name_ar']);
        $units = Unit::where('status',1)->get();
        $stores = Store::where('status',1)->get(['id','code','name_en','name_ar']);
        // $getLastNumber = ReceiveItem::orderBy('id','desc')->first();
        return view('store::receive_items.create',compact('brands','stores','employees','units','companies','branches','vendors','clients','products'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //  dd($request->all());
        // dd(explode(",",$request->vendor_or_store_id)[0],explode(",",$request->vendor_or_store_id)[1]);
        // dd(explode(",",$request->acc_account_id[0])[0],explode(",",$request->acc_account_id[0])[1]);
        // $input = $request->except(['_token']);
        DB::beginTransaction(); // Start transaction
        if(empty($request->serial) && $request->serial == null){
             return redirect()->back()->with([
            'message' => __('you should add atleast one trans details '),
        ]);
        }
        try{
          $receive_item = new StTransHead();
          $receive_item->invoice_number=$request->invoice_number;
          $receive_item->company_id=$request->company_id_head;
          $receive_item->branch_id=$request->branch_id_head;
          $receive_item->client_id= explode(',',$request->vendor_or_store_id)[0];
          $receive_item->vendor_or_store_type= explode(',',$request->vendor_or_store_id)[1];
          $receive_item->store_id= $request->store_id;
          $receive_item->trans_type= $request->type_head;
          $receive_item->type= $request->type_head;
          $receive_item->client_type= $request->to_type;
          $receive_item->receipt_assets= $request->receipt_assets ?? 0;
          $receive_item->date=$request->date_head;
        //   $receive_item->status=$request->status_head;
          $receive_item->note=$request->note_head;

          $receive_item->save();
          foreach($request->serial as $key=>$serial){
              $receive_item_detail = new StTransDetail();
              $receive_item_detail->serial=$request->serial[$key];
              $receive_item_detail->product_id=explode(",",$request->product_id[$key])[0];
              $receive_item_detail->unit_id=$request->unit_id[$key];
              $receive_item_detail->quantity=$request->quantity[$key];
              $receive_item_detail->remain_quantity=$request->quantity[$key];
              $receive_item_detail->note=$request->note[$key] != null ? $request->note[$key] : null;
              $receive_item_detail->price=$request->price[$key];
              $receive_item_detail->st_trans_head_id=$receive_item->id;
              $receive_item_detail->save();
              
              
              
              
              
            //   $product = Product::find($receive_item_detail->product_id);
            //     if($receive_item->trans_type == 'receive_item' || $receive_item->trans_type == 'return_invoice'){
            //     $product->current_balance = $product->current_balance + $receive_item_detail->quantity;
            //     }elseif($receive_item->trans_type == 'invoice' || $receive_item->trans_type == 'return_item'){
            //         $product->current_balance = $product->current_balance - $receive_item_detail->quantity;
            //     }
            //     $product->save();
            //   if($request->type_head == 'purchase_order'){
            //       $purchase_order = new UsedOrderPurchase();
            //       $purchase_order->receive_item_id=$receive_item->id;
            //       $purchase_order->product_id=$receive_item_detail->product_id;
            //       $purchase_order->receive_item_detail_id=$receive_item_detail->id;
            //       $purchase_order->quantity=$receive_item_detail->quantity;
            //       $purchase_order->remain=$receive_item_detail->quantity;
            //       $purchase_order->save();
            //   }
               $product_ids = $request->product_id;
                if(!empty($product_ids)){
                    foreach($product_ids as $product_id){
                        $product = Product::find($product_id);
                        $product->calculateTotalBalance();
                    }
                }
             
            //  $this->calc_product_balance(explode(",",$request->product_id[$key])[0]);
          }
          
           DB::commit();
        } catch (\Illuminate\Database\QueryException $e) {
                // Handle the exception
                DB::rollBack();
                
                
                // dd($e);
            Log::error('message =>'. $e->getMessage());
                 return redirect()->back()->with([
                    'error' => 'error',
                ]);
            }

        return redirect()->route('admin.receive_items.edit',$receive_item->id)->with([
            'message' => 'Created successfully',
        ]);

    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('store::receive_items.show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(!auth('admin')->user()->can('update_receive_item')){
            return redirect()->back();
        }
        $companies=Company::where('status',1)->get();
        $branches=Branch::where('status',1)->get();
        $products=Product::where('status',1)->where('type','service')->get();
        $vendors=Client::where('status',1)->where('type',"Vendor")->get(['id','code','name_en','name_ar']);
        $clients=Client::where('status',1)->where('type',"Client")->get(['id','code','name_en','name_ar']);
        $employees=Employee::where('status',1)->get(['id','code','name_en','name_ar']);
        $stores = Store::where('status',1)->get(['id','code','name_en','name_ar']);

        $units = Unit::where('status',1)->get();
        $brands=Brand::where('type','product')->where('status',1)->get();
        $receive_item = StTransHead::with('st_trans_details')->where('id',$id)->first();
        $files = PurchaseOrderFile::where('st_trans_head_id',$receive_item->id)->get();
        $banks = AccBank::get();
        $checkfinancial = AccBank::where('code',$receive_item->financial_disclosure_code)->first();
        if(!$checkfinancial){
            $checkfinancial = Employee::where('code',$receive_item->financial_disclosure_code)->first();
        }
        
        
         $prev = $receive_item::where('id', '<', $receive_item->id)
        ->where('type',$receive_item->type)
            ->where('trans_type',$receive_item->trans_type)
            ->when(session()->has('date_from') ,function($query){$query->where('date','>=',Carbon::parse(session()->get('date_from')));})
            ->when(session()->has('date_to') ,function($query){$query->where('date','<=',Carbon::parse(session()->get('date_to')));})
            ->when(session()->has('fromorto') ,function($query){$query->where('client_type',session()->get('fromorto'));})
            ->when(session()->has('party_id') ,function($query){$query->where('client_id',explode(',',session()->get('party_id')[0]));})
            ->when(session()->has('store_id') ,function($query){$query->where('store_id',session()->get('store_id'));})
            ->orderBy('id', 'desc')
            ->first();
        
        $next = $receive_item::where('id', '>', $receive_item->id)
            ->where('type',$receive_item->type)
            ->where('trans_type',$receive_item->trans_type)
             ->when(session()->has('date_from') ,function($query){$query->where('date','>=',Carbon::parse(session()->get('date_from')));})
            ->when(session()->has('date_to') ,function($query){$query->where('date','<=',Carbon::parse(session()->get('date_to')));})
            ->when(session()->has('fromorto') ,function($query){$query->where('client_type',session()->get('fromorto'));})
            ->when(session()->has('party_id') ,function($query){$query->where('client_id',explode(',',session()->get('party_id')[0]));})
            ->when(session()->has('store_id') ,function($query){$query->where('store_id',session()->get('store_id'));})
            
            ->orderBy('id', 'asc')
            ->first();
        return view('store::receive_items.edit',compact('prev','next','brands','stores','employees','units','receive_item','companies','branches','vendors','clients','products','files','banks','checkfinancial'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        
        // dd($request->all());
        //           
        if(empty($request->serial) && $request->serial == null){
             return redirect()->back()->with([
            'message' => __('you should add atleast one transaction details '),
        ]);
        }
            DB::beginTransaction(); // Start transaction
    try{
        
        $receive_item = StTransHead::find($id);
          $receive_item->invoice_number=$request->invoice_number;
          $receive_item->company_id=$request->company_id_head;
          $receive_item->branch_id=$request->branch_id_head;
          $receive_item->client_id= explode(',',$request->vendor_or_store_id)[0];
          $receive_item->vendor_or_store_type= explode(',',$request->vendor_or_store_id)[1];
          $receive_item->store_id= $request->store_id;
          $receive_item->trans_type= $request->type_head;
          $receive_item->type= $request->type_head;
          $receive_item->client_type= $request->to_type;
          $receive_item->receipt_assets= $request->receipt_assets??0;
          $receive_item->date=$request->date_head;
        //   $receive_item->status=$request->status_head;
          $receive_item->note=$request->note_head;

          $receive_item->save();
          $ids_array=[];
          
          foreach ($request->serial as $key => $serial) {
            $receive_item_detail = StTransDetail::find($request->id[$key]);

            if (!$receive_item_detail) {
                $receive_item_detail = new StTransDetail();
            }
            //   $old_quantity =$receive_item_detail->quantity; 
              $receive_item_detail->serial=$key + 1;
              $receive_item_detail->product_id=explode(",",$request->product_id[$key])[0];
              $receive_item_detail->unit_id=$request->unit_id[$key];
                $new_quantity = $request->quantity[$key];
                $original_quantity = $receive_item_detail->quantity;
                $original_remain_quantity = $receive_item_detail->remain_quantity;
                
                if ($original_quantity >= $new_quantity) {
                    // Case: New quantity is less than or equal to the current quantity
                    $remain_difference = $original_quantity - $new_quantity;
                
                    if ($original_quantity != $original_remain_quantity) {
                        // If there is already used quantity, adjust remain_quantity accordingly
                        if ($remain_difference <= $original_remain_quantity) {
                            $receive_item_detail->quantity = $new_quantity;
                            $receive_item_detail->remain_quantity -= $remain_difference;
                        }
                    } else {
                        // If all quantity was available, update both values
                        $receive_item_detail->quantity = $new_quantity;
                        $receive_item_detail->remain_quantity = $new_quantity;
                    }
                } else {
                    // Case: New quantity is greater than the original quantity
                    $added_quantity = $new_quantity - $original_quantity;
                    $receive_item_detail->remain_quantity += $added_quantity;
                    $receive_item_detail->quantity = $new_quantity;
                  


                }

              $receive_item_detail->note=$request->note[$key] != null ? $request->note[$key] : null;
              $receive_item_detail->st_trans_head_id=$receive_item->id;
              $receive_item_detail->save();
             $ids_array[]= $receive_item_detail->id;

            //   $UsedOrderPurchase = UsedOrderPurchase::where('st_trans_head_id',$receive_item->id)->where('st_trans_detail_id',$receive_item_detail->id)->where('product_id',$receive_item_detail->product_id)->first();
            //   if($UsedOrderPurchase){
            //   $UsedOrderPurchase->remain = $receive_item_detail->remain_quantity;
            //   $UsedOrderPurchase->quantity = $receive_item_detail->quantity;
            //   $UsedOrderPurchase->save();
                  
            //   }
              
                //  $product = Product::find($receive_item_detail->product_id);
                // if($receive_item->trans_type == 'receive_item' || $receive_item->trans_type == 'return_invoice'){
                // $product->current_balance = ($product->current_balance + ($receive_item_detail->quantity - $old_quantity));
                // }elseif($receive_item->trans_type == 'invoice' || $receive_item->trans_type == 'return_item'){
                //     $product->current_balance = ($product->current_balance - $receive_item_detail->quantity);
                // }
                // $product->save();
            //   if($request->type_head == 'purchase_order'){
            //     $purchase_order = UsedOrderPurchase::where('receive_item_id',$receive_item->id)->where('product_id',$receive_item_detail->product_id)->first();
            //       if(!$purchase_order){
            //         $purchase_order = new UsedOrderPurchase();
            //       }
            //       $purchase_order->receive_item_id=$receive_item->id;
            //       $purchase_order->product_id=$receive_item_detail->product_id;
            //       $purchase_order->receive_item_detail_id=$receive_item_detail->id;
            //       $purchase_order->quantity=$receive_item_detail->quantity;
            //       $purchase_order->remain=$receive_item_detail->quantity;
            //       $purchase_order->save();
            //   }
            
            
           
              }
              $product_ids = StTransDetail::where('st_trans_head_id',$receive_item->id)->pluck('product_id');
            StTransDetail::where('st_trans_head_id',$receive_item->id)->whereNotIn('id',$ids_array)->delete();
            

                if(!empty($product_ids)){
                    foreach($product_ids as $product_id){
                        $product = Product::find($product_id);
                        $product->calculateTotalBalance();
                    }
                }
            DB::commit();
            } catch (\Illuminate\Database\QueryException $e) {
                // Handle the exception
                DB::rollBack();
                 Log::error('message =>'. $e->getMessage());
                 return redirect()->back()->with([
                    'error' => 'error',
                ]);
                // dd($e);
            }

        return redirect()->route('admin.receive_items.edit',$receive_item->id)->with([
            'message' => 'Updated successfully',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(Request $request ,$id)
    {
        if(!auth('admin')->user()->can('delete_receive_item')){
            return redirect()->back();
        }
        $receive_item = StTransHead::with('st_trans_details')->findOrFail($id);

       
        $receive_item->st_trans_details()->delete();

        $receive_item->delete();

        return redirect()->route('admin.receive_items.index')->with([
            'message' => 'Deleted successfully',
        ]);
    }
   
  
    public function deleteall(Request $request)
    {
        $ids = $request->ids;
        StTransHead::whereIn('id',$ids)->delete();
        return response()->json([
            'success' => 'Deleted successfully'
        ]);
    }
    public function checkInvoiceNumberHead(Request $request)
    {
        $serial = $request->serial;
        $receive_item = StTransHead::where('serial',$serial)->first();
        if($receive_item){
            return response()->json([
            'message' => '0'
        ]);
        }
        return response()->json([
            'message' => '1'
        ]);
    }
  
     public function update_receive_item_details_row(Request $request){
        //  dd($request->all());
         $message = __('admin.Updated failed');
        $receive_item_detail = StTransDetail::find($request->id);
        $receive_item_detail->serial=$request->serial;
        $receive_item_detail->quantity=$request->quantity;
        $receive_item_detail->product_id=explode(",",$request->product_id)[0];
        $receive_item_detail->note=$request->note;
        
       
        $res=$receive_item_detail->update();
        if($res){
            $message = __('admin.Updated successfully');
        }
         return response()->json([
            'message' => $message,
            'roundDate' =>$receive_item_detail
        ],200);
    }
    public function delete_receive_item_details_row(Request $request){
        //  dd($request->all());
        $receive_item_detail = StTransDetail::find($request->id);
       
        $receive_item_detail->delete();
       
        return response()->json([
            'message' => __('admin.Deleted successfully'),
        ]);
   }
   public function print_transaction($id){
       $receive_item = StTransHead::with('st_trans_details')->where('id',$id)->first();
       $stTransHeadController = new StTransHeadController();
        
       $total_qty= $receive_item->st_trans_details->sum('quantity');
       $arabicWords = session()->get('locale')=='ar' ? $stTransHeadController->convertNumberToArabicWords($total_qty):$stTransHeadController->convertNumberToEnglishWords($total_qty);
       return view('store::receive_items.print',compact('receive_item','arabicWords'));
       
   }
   public function calc_all_product_balance(){
      $products = Product::all();
        foreach($products as $product){
           $receive_item_detail = StTransDetail::whereHas('st_trans_head',function($query){
           return $query->where('trans_type','receive_item');
       })->where('product_id',$product->id)->selectRaw('sum(quantity) as sum_quantity')->first();
       
           $receive_item_detail1 = StTransDetail::whereHas('st_trans_head',function($query){
           return $query->where('trans_type','return_item');
       })->where('product_id',$product->id)->selectRaw('sum(quantity) as sum_quantity')->first();
       $product->current_balance = $product->start_quantity +  $receive_item_detail->sum_quantity - $receive_item_detail1->sum_quantity;
       $product->save();
            
        }
        return back()->with([
            'message' => 'Updated successfully',
        ]);
       
   }
   public function calc_product_balance($id){
      $product = Product::find($id);
           $receive_item_detail = StTransDetail::whereHas('st_trans_head',function($query){
           return $query->where('trans_type','receive_item');
       })->where('product_id',$product->id)->selectRaw('sum(quantity) as sum_quantity')->first();
       
           $receive_item_detail1 = StTransDetail::whereHas('st_trans_head',function($query){
           return $query->where('trans_type','return_item');
       })->where('product_id',$product->id)->selectRaw('sum(quantity) as sum_quantity')->first();
       $product->current_balance = $product->start_quantity +  $receive_item_detail->sum_quantity - $receive_item_detail1->sum_quantity;
       $product->save();
            
        
        return ;
       
   }
   
   public function getProductCategory(Request $request){
       $locale = session()->get('locale');
    //   $product_category_ids = BrandCategory::where('brand_id',$request->brand_id)->get()->pluck('product_category_id');
       $product_categories = ProductCategory::where('brand_id',$request->brand_id)->select("id","name_$locale as name")->where('status',1)->get();
       
       return response()->json(['product_categories' => $product_categories]);
   }
   public function getProductSubCategory(Request $request){
       $locale = session()->get('locale');
       $product_sub_categories = ProductSubCategory::where('brand_id',$request->brand_id)->where('category_id',$request->product_category_id)->select("id","name_$locale as name")->where('status',1)->get();
       
       return response()->json(['product_sub_categories' => $product_sub_categories]);
   }
   public function getSubSubCategory(Request $request){
       $locale = session()->get('locale');
       $sub_sub_categories = SubSubCategory::where('brand_id',$request->brand_id)->where('category_id',$request->product_category_id)
       
       ->when($request->has('product_sub_category_id'),function($q)use($request){
           return $q->where('product_sub_category_id',$request->product_sub_category_id);
       })
       
       ->select("id","name_$locale as name")->where('status',1)->get();
       
       return response()->json(['sub_sub_categories' => $sub_sub_categories]);
   }
   public function getProduct(Request $request){
       $locale = session()->get('locale');
       $products = Product::query()
    ->when($request->brand_id, function ($query, $brand_id) {
        $query->where('brand_id', $brand_id);
    })
    ->when($request->product_category_id, function ($query, $category_id) {
        $query->where('product_category_id', $category_id);
    })
    ->when($request->product_sub_category_id, function ($query, $sub_category_id) {
        $query->where('product_sub_category_id', $sub_category_id);
    })
    ->where('status', 1)
    ->get();

       
       return response()->json(['products' => $products]);
   }
   public function getLatestMovNum(Request $request){
        $latest_number = 1;
        $latest = StTransHead::where('trans_type', $request->type)
            ->orderByRaw('CAST(invoice_number AS UNSIGNED) DESC')
            ->first();
        
        if ($latest) {
            $latest_number = (int) $latest->invoice_number + 1;
        }

        return response()->json(['latest_number'=>$latest_number]);
    }
    public function confirmPurchaseOrder(Request $request){
        //dd($request->all());
        $order = StTransHead::find($request->id);
        $order->confirm = $request->status;
        $order->note = $request->note;
        $order->save();
        $order = StTransHead::find($request->id);
        $orderDetails = StTransDetail::where('st_trans_head_id',$order->id)->first();
        $check = StTransHead::where('operation_number',$order->operation_number)->where('trans_type','invoice')->where('type','purchases')->first();
        $latest = StTransHead::where('trans_type','invoice')->where('type','purchases')->latest()->first();
        
        $checkfinancial = AccBank::where('code',$order->financial_disclosure_code)->first();
        $client_type = 'bank';
        $vendor_or_store_type = 'Modules\ReceivableAndPayable\Entities\AccBank';
        if(!$checkfinancial){
            $checkfinancial = Employee::where('code',$order->financial_disclosure_code)->first();
            $client_type = 'employee';
            $vendor_or_store_type = 'Modules\Hr\Entities\Employee';
        }
        
        if(!$check && $request->status == '1'){
            $st_trans_head = new StTransHead();
            $st_trans_head->operation_number = $order->operation_number;
            $st_trans_head->invoice_number = ($latest)?$latest->invoice_number + 1 : 1;
            
            $st_trans_head->company_id = $order->company_id;
            $st_trans_head->branch_id = $order->branch_id;
            $st_trans_head->acc_currency_id = $order->acc_currency_id;
            $st_trans_head->client_id = $checkfinancial->id;
            $st_trans_head->employee_id = $order->client_id;
            $st_trans_head->store_id = $order->store_id;
            $st_trans_head->trans_type = 'invoice';
            $st_trans_head->type = 'purchases';
            $st_trans_head->vendor_or_store_type = $vendor_or_store_type;
            $st_trans_head->check_tax = $order->check_tax ?? 0;
            $st_trans_head->check_tax_schedule = $order->check_tax_schedule ?? 0;
            $st_trans_head->client_type = $client_type;
            $st_trans_head->total_value = $orderDetails->quantity * $orderDetails->price;
            //$st_trans_head->total_value_after_discount = $order->total_value_after_discount;
            $st_trans_head->total_invoice = $orderDetails->quantity * $orderDetails->price;
            $st_trans_head->total_value_after_discount = $st_trans_head->total_value;
            $st_trans_head->total_value_after_schedule = $st_trans_head->total_value;
            $st_trans_head->date = $order->date;
            $st_trans_head->note = $request->note;
            $st_trans_head->representative_id = $order->representative_id;
            $st_trans_head->confirm = $request->status;
            $st_trans_head->financial_disclosure_code = $order->financial_disclosure_code; 
            $st_trans_head->save();
        
            
           
            $st_trans_detail = new StTransDetail();
            $st_trans_detail->serial = 1;
            $st_trans_detail->product_id = $orderDetails->product_id;
            
            $st_trans_detail->unit_id = $orderDetails->unit_id;
            $st_trans_detail->quantity = $orderDetails->quantity;
            $st_trans_detail->remain_quantity = $orderDetails->quantity;
            $st_trans_detail->price = $orderDetails->price;
            $st_trans_detail->total_value = $orderDetails->quantity * $orderDetails->price;
            $st_trans_detail->total_value_after_discount = $orderDetails->quantity * $orderDetails->price;
            $st_trans_detail->total_value_after_schedule = $st_trans_detail->total_value;
            $st_trans_detail->total_invoice = $orderDetails->quantity * $orderDetails->price;
            $st_trans_detail->note = $request->note;
            $st_trans_detail->st_trans_head_id = $st_trans_head->id;
            
            $st_trans_detail->save();
            
            
            $files = PurchaseOrderFile::where('st_trans_head_id',$order->id)->get();
            
            foreach($files as $file){
                $add = new PurchaseOrderFile();
                $add->type = 'invoice';
                $add->file = $file->file;
                $add->real_name = $file->real_name;
                $add->st_trans_head_id = $st_trans_head->id;
                $add->save();
            }
            $number = explode('-',$order->invoice_number)[0];
            $last_transaction = (AccTransactionHead::latest()->first())?AccTransactionHead::latest()->first()->id + 1 : 1;
            
            // add AccTransactionHead
            $acc_transaction_head = new AccTransactionHead();
            $acc_transaction_head->j_entry = $number.'-'.$last_transaction;
            $acc_transaction_head->company_id = $order->company_id;
            $acc_transaction_head->branch_id = $order->branch_id;
            $acc_transaction_head->credit_amount= $st_trans_head->total_invoice;
            $acc_transaction_head->debit_amount = $st_trans_head->total_invoice;
            $acc_transaction_head->date = $order->date;
            $acc_transaction_head->acc_transaction_type_id = AccTransactionType::where('code','01')->first()->id;
            $acc_transaction_head->status=1;
            $acc_transaction_head->source='po';
            $acc_transaction_head->note = $request->note;
            $acc_transaction_head->save();
            
            $product = Product::find($st_trans_detail->product_id);
             
             $getLastNumber = AccTransactionDetail::orderBy('id','desc')->first();
             
            // add AccTransactionDetail debit
            $acc_transaction_detail = new AccTransactionDetail();
            $acc_transaction_detail->serial = ($getLastNumber)?((int)$getLastNumber->serial + 1):1 ;
            $acc_transaction_detail->operation_number = explode("-", $order->operation_number)[0];
            $acc_transaction_detail->company_id = $order->company_id;
            $acc_transaction_detail->branch_id = $order->company_id;
            $acc_transaction_detail->acc_account_id = (AccAccount::where('code',$product->acc_accounts)->first())?AccAccount::where('code',$product->acc_accounts)->first()->id:'';
            $acc_transaction_detail->acc_account_code = $product->acc_accounts;
            $acc_transaction_detail->credit_amount = 0;
            $acc_transaction_detail->acc_currency_id = 1;
            $acc_transaction_detail->debit_amount = $st_trans_head->total_invoice;
            $acc_transaction_detail->date = $order->date;
            $acc_transaction_detail->acc_transaction_type_id = $acc_transaction_head->acc_transaction_type_id;
            $acc_transaction_detail->note = $acc_transaction_head->note;
            $acc_transaction_detail->acc_transaction_head_id = $acc_transaction_head->id;
            $acc_transaction_detail->j_entry_number = $acc_transaction_head->j_entry;
            $acc_transaction_detail->save();
            
            $getLastNumber = AccTransactionDetail::orderBy('id','desc')->first();
            
            
            // add AccTransactionDetail credit
            $acc_transaction_detail = new AccTransactionDetail();
            $acc_transaction_detail->serial = ($getLastNumber)?((int)$getLastNumber->serial + 1):1 ;
            $acc_transaction_detail->company_id = $order->company_id;
            $acc_transaction_detail->operation_number = explode("-", $order->operation_number)[0];
            $acc_transaction_detail->branch_id = $order->company_id;
            $acc_transaction_detail->acc_account_id = ($checkfinancial)?$checkfinancial->acc_account_id:120;
            $acc_transaction_detail->acc_account_code = ($checkfinancial)?AccAccount::where('id',$checkfinancial->acc_account_id)->first()->code:111001;
            $acc_transaction_detail->credit_amount = $st_trans_head->total_invoice;
            $acc_transaction_detail->acc_currency_id = 1;
            $acc_transaction_detail->debit_amount = 0;
            $acc_transaction_detail->date = $order->date;
            $acc_transaction_detail->acc_transaction_type_id = $acc_transaction_head->acc_transaction_type_id;
            $acc_transaction_detail->note = $acc_transaction_head->note;
            $acc_transaction_detail->acc_transaction_head_id = $acc_transaction_head->id;
            $acc_transaction_detail->j_entry_number = $acc_transaction_head->j_entry;
            $acc_transaction_detail->save();
            
            
            //return response()->json(['message' => 'done']);
        }
    }

public function getParties(Request $request)
{
    $type = $request->party_type;
    $locale = app()->getLocale();

    switch ($type) {
        case 'vendor':
            $model = \Modules\ReceivableAndPayable\Entities\Client::query();
            $class = 'Modules\\ReceivableAndPayable\\Entities\\Client';
            break;

        case 'client':
            $model = \Modules\ReceivableAndPayable\Entities\Client::query();
            $class = 'Modules\\ReceivableAndPayable\\Entities\\Client';
            break;

        case 'store':
            $model = \Modules\store\Entities\Store::query();
            $class = 'Modules\\store\\Entities\\Store';
            break;

        case 'employee':
            $model = \Modules\Hr\Entities\Employee::query();
            $class = 'App\\Hr\\Entities\\Employee';
            break;

        default:
            return response()->json([]);
    }

    $data = $model->when(in_array($type,['vendor','client']),function($q)use($type){
        $q->where('type',$type);
    })->select('id', 'code', 'name_ar', 'name_en')->get();

    return response()->json(
        $data->map(function ($item) use ($class, $locale) {
            return [
                'value' => $item->id . ',' . $class,
                'text'  => $locale === 'ar'
                    ? $item->code . ' - ' . $item->name_ar
                    : $item->code . ' - ' . $item->name_en,
            ];
        })
    );
}

}
