<?php

namespace Modules\Store\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Modules\Admin\Entities\Company;
use Modules\Restaurant\Entities\Branch;
use Modules\Store\Entities\Product;
use Modules\Store\Entities\Store;
use Modules\Store\Entities\ProductStore;

use Modules\Erp\Entities\Client;
use Modules\Store\Entities\ReceiveItem;
use Modules\Store\Entities\ReceiveItemDetail;
use Modules\Hr\Entities\Employee;
use Modules\Store\Entities\Brand;
use Modules\Store\Entities\ProductCategory;
use Modules\Store\Entities\ProductSubCategory;
use DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
class ReportController extends Controller
{
   public function __construct()
    {
        $this->middleware('auth:admin');
        // $this->middleware(['permission:show_acc_transaction_head_profit_and_loss|show_acc_transaction_head_balance_references|show_acc_transaction_head_statement|delete_acc_transaction_head']);

              
    }
   

   public function product_movement_statments(Request $request){
    //   dd($request->all());
    $total=0.00;
    $start_balance=0.0; 
    $companies=Company::where('status',1)->get();
    $branches=Branch::where('status',1)->get();
    $products=Product::where('status',1)->
     when(request()->input('brand'),function($query){$query->where('brand_id',request()->input('brand'));})->
        when(request()->input('product_category'),function($query){$query->where('product_category_id',request()->input('product_category'));})->
        when(request()->input('product_sub_category'),function($query){$query->where('product_sub_category_id',request()->input('product_sub_category'));})
    ->get();
    $stores=Store::where('status',1)->get();
    $brands=Brand::where('status',1)->get();
    $product_categories=ProductCategory::where('brand_id',request()->input('brand'))->where('status',1)->get();
    $product_sub_categories=ProductSubcategory::where('brand_id',request()->input('brand'))->where('category_id',request()->input('product_category'))->where('status',1)->get();
    $receive_item_details=[];
    $request_store_ids = [];
    $product_ids = [];
    
    if(request()->input('brand')){
         $product_ids=Product::
        when(request()->input('brand'),function($query){$query->where('brand_id',request()->input('brand'));})->
        when(request()->input('product_category'),function($query){$query->where('product_category_id',request()->input('product_category'));})->
        when(request()->input('product_sub_category'),function($query){$query->where('product_sub_category_id',request()->input('product_sub_category'));})
    ->pluck('id')->toArray();
    }
    $product_from[] = $request->product_from;
   
    
    $productFrom = (!isset($request->product_from)) ? $product_ids : $product_from;
    // dd($productFrom);
    
    // if(isset($request->product_from)){
        if($request->chose == 0){
            // $request_store_ids = array_merge($request_store_ids, $request->store_id);
            $request_store_ids []= $request->store_id;
            $product_stores=ProductStore::whereIn('product_id',$productFrom)->where('store_id',$request->store_id)->get();
            foreach($product_stores as $product_store){
                $start_balance += $product_store->start_quantity;    
            }
        }else{
             $request_store_ids[]=$request->store_from;
             $request_store_ids[]=$request->store_to;
            $product_stores=ProductStore::whereIn('product_id',$productFrom)->whereBetween('store_id',[$request->store_from,$request->store_to])->get();
            foreach($product_stores as $product_store){
                $start_balance += $product_store->start_quantity;    
            }
        }
       
       if(isset($request->date_from)){
       $receive_item_details =StTransHead::join('st_trans_details','st_trans_heads.id','st_trans_details.st_trans_head_id')
        ->where('st_trans_heads.type' ,'!=', 'purchases')
        ->whereNull('st_trans_details.deleted_at')
       ->when(($request->date_from),function($query)use($request){
           $query->where('st_trans_heads.date','<',carbon::parse($request->date_from));
       })
       ->when(!empty($productFrom),function($query)use($productFrom){$query->whereIn('st_trans_details.product_id',$productFrom);})
       ->when($request->company_id,function($query)use($request){$query->where('st_trans_heads.company_id',$request->company_id);})
       ->when($request->branch_id,function($query)use($request){$query->where('st_trans_heads.branch_id',$request->branch_id);})
      ->when($request->store_id, function($query) use ($request) {
            $query->where(function($query) use ($request) {
                $query->where('st_trans_heads.store_id', $request->store_id)
                      ->orWhere(function($query) use ($request) {
                          $query->where('st_trans_heads.client_id', $request->store_id)
                                ->where('st_trans_heads.vendor_or_store_type', 'Modules\\Store\\Entities\\Store');
                      });
            });
        })

      ->select('st_trans_heads.date as date','st_trans_heads.trans_type as trans_type','st_trans_heads.store_id as store_id','st_trans_heads.type as type', 'st_trans_details.quantity as quantity', 'st_trans_heads.invoice_number as number')->orderBy('date','asc')->get();
          $sum_debit=0;$sum_credit=0;$sum_diff=0;
       }

        foreach($receive_item_details as $receive_item_detail){
       
        if(in_array($receive_item_detail->store_id,$request_store_ids)){
            if($receive_item_detail->trans_type == "receive_item" || $receive_item_detail->trans_type == "return_invoice"){
             $diff = $start_balance + $receive_item_detail->quantity;
              $sum_debit +=$receive_item_detail->quantity;
              
             }elseif($receive_item_detail->trans_type =="return_item" || $receive_item_detail->trans_type =="invoice"){
             $diff = $start_balance - $receive_item_detail->quantity;
              $sum_credit +=$receive_item_detail->quantity;
              
             }
            
        }else{
            
            if($receive_item_detail->trans_type == "return_item" || $receive_item_detail->trans_type == "invoice"){
             $diff = $start_balance + $receive_item_detail->quantity;
              $sum_debit +=$receive_item_detail->quantity;
              
             }elseif($receive_item_detail->trans_type =="receive_item" || $receive_item_detail->trans_type =="return_invoice"){
             $diff = $start_balance - $receive_item_detail->quantity;
              $sum_credit +=$receive_item_detail->quantity;
              
             }
            
        }
        $sum_diff +=$diff;
        $start_balance =$diff;
        
        }
        $receive_item_details =StTransHead::with(['store'])
        ->join('st_trans_details','st_trans_heads.id','=','st_trans_details.st_trans_head_id')
        ->join('products','st_trans_details.product_id','=','products.id')
              ->where('st_trans_heads.type' ,'!=', 'purchases')
        ->whereNull('st_trans_details.deleted_at')
       ->when($request->date_from, function ($query) use ($request) {
            $query->where('st_trans_heads.date', '>=', Carbon::parse($request->date_from));
        })
        ->when($request->date_to, function ($query) use ($request) {
            $query->where('st_trans_heads.date', '<=', Carbon::parse($request->date_to));
        })

       ->when(!empty($productFrom),function($query)use($productFrom){$query->whereIn('st_trans_details.product_id',$productFrom);})
       ->when($request->company_id,function($query)use($request){$query->where('st_trans_heads.company_id',$request->company_id);})
       ->when($request->branch_id,function($query)use($request){$query->where('st_trans_heads.branch_id',$request->branch_id);})
        ->when($request->store_id, function($query) use ($request) {
                    $query->where(function($query) use ($request) {
                        $query->where('st_trans_heads.store_id', $request->store_id)
                              ->orWhere(function($query) use ($request) {
                                  $query->where('st_trans_heads.client_id', $request->store_id)
                                        ->where('st_trans_heads.vendor_or_store_type', 'Modules\\Store\\Entities\\Store');
                              });
                    });
                })
      ->select('st_trans_heads.id','st_trans_heads.client_id','store_id','st_trans_heads.vendor_or_store_type','st_trans_heads.date as date','st_trans_heads.trans_type as trans_type','st_trans_heads.type as type','st_trans_heads.client_type as client_type', 'st_trans_details.quantity as quantity', 'st_trans_heads.invoice_number as number','products.name_en as product_name_en','products.name_ar as product_name_ar','products.code as product_code','products.id as product_id')
      ->when(request()->input('order_by') == 'date', function($query){$query->orderBy('date','asc')->orderBy('product_id','asc');})
      ->when(request()->input('order_by') == 'product', function($query){$query->orderBy('product_id','asc')->orderBy('date','asc');})
      ->get();
        // dd($receive_item_details[0]);
    // }
       return view('store::reports.product_movement_statments',compact('request_store_ids','companies','brands','product_categories','product_sub_categories','branches','products','stores','start_balance','receive_item_details'));
      
   }

   public function storage_limit_reports(Request $request){
       $products=[];
      if(isset($request->report_type)){
           
           $products = Product::with('product_stores')
            // ->when($request->report_type == "min_quantity", function ($query) {
            //     return $query->whereRaw('current_balance < min_quantity');
            // })
            // ->when($request->report_type == "max_quantity", function ($query) {
            //     return $query->join('product_stores', 'product_stores.product_id', '=', 'products.id')
            //         ->groupBy('products.id')
            //         ->havingRaw('SUM(product_stores.start_quantity) > products.max_quantity');
            // })
            // ->when($request->report_type == "reorder_quantity", function ($query) {
            //     return $query->whereRaw('current_balance <= reorder_quantity');
            // })
            ->get();
        //   dd($products[0]);
      }
       
           
       return view('store::reports.storage_limit_reports',compact('products'));
       
   }
   public function new_store_balances(Request $request){
       
        $stores=Store::get(['id','name_en','name_ar']);
         $brands=Brand::where('status',1)->get();
    $product_categories=ProductCategory::where('status',1)->where('brand_id',$request->brand)->get();
    $product_sup_categories=ProductSubCategory::where('status',1)->where('brand_id',$request->brand)->where('category_id',$request->product_category)->get();
    
       $product_ids=[];
        if($request->brand){
             $product_ids = Product::
            when($request->brand,function($query)use($request){$query->where('brand_id',$request->brand);})->
            when($request->product_category,function($query)use($request){$query->where('product_category_id',$request->product_category);})->
            when($request->product_sub_category,function($query)use($request){$query->where('product_sub_category_id',$request->product_sub_category);})
            ->pluck('id');
        }
        $product_ids[]=6;
        $storeId = $request->input('store_id');
        $start_balance=0;
        $products = Product::
            join('st_trans_details', 'st_trans_details.product_id', '=', 'products.id')
            ->join('st_trans_heads', 'st_trans_heads.id', '=', 'st_trans_details.st_trans_head_id')
             ->join('mov_descs', function ($join) {
                $join->on('st_trans_heads.trans_type', '=', 'mov_descs.type')
                     ->on('st_trans_heads.type', '=', 'mov_descs.type_type')
                     ->whereIn('mov_descs.stock', [1, -1]);
            })
            ->when(($request->date_from), function ($query) use ($request) {
                $query->where('st_trans_heads.date', '<', Carbon::parse($request->date_from));
            })
            ->when(!empty($product_ids), function ($query) use ($product_ids) {
                $query->whereIn('st_trans_details.product_id', $product_ids);
            })
            ->when($storeId, function ($query) use ($storeId) {
                $query->where(function ($query) use ($storeId) {
                    $query->where('st_trans_heads.store_id', $storeId)
                          ->orWhere(function ($query) use ($storeId) {
                              $query->where('st_trans_heads.client_id', $storeId)
                                    ->where('st_trans_heads.vendor_or_store_type', 'Modules\\Store\\Entities\\Store');
                          });
                });
            })
             ->select(
                'st_trans_heads.id as st_trans_head_id',
                'st_trans_details.id as st_trans_detail_id',
                'products.id as product_id',
                'st_trans_heads.store_id',
                'st_trans_heads.vendor_or_store_type',
                'st_trans_heads.date as date',
                'st_trans_heads.trans_type as trans_type',
                'st_trans_heads.trans_type as type',
                'st_trans_details.quantity', // تجميع الكمية لكل منتج
                // DB::raw('SUM(st_trans_details.quantity) as total_quantity'), // تجميع الكمية لكل منتج
                'st_trans_heads.invoice_number as number')
                ->orderBy('st_trans_heads.date', 'asc')
                ->get();
                
                dd($products[0]);
                
        
        $products = $products->map(function ($product) use ($storeId, &$start_balance) {
                   $start_balance = 0;

            if ($product->store_id == $storeId) {
                if (in_array($product->type, ["receive_item", "return_invoice"])) {
                    $start_balance += $product->total_quantity;
                } elseif (in_array($product->type, ["return_item", "invoice"])) {
                    $start_balance -= $product->total_quantity;
                }
            } else {
                if (in_array($product->type, ["return_item", "invoice"])) {
                    $start_balance += $product->total_quantity;
                } elseif (in_array($product->type, ["receive_item", "return_invoice"])) {
                    $start_balance -= $product->total_quantity;
                }
            }
        
            // إضافة start_balance إلى العنصر الحالي
            $product->start_balance = $start_balance;
        
            return $product;
        });
        dd($products);


           
      
            
         
       
      
       
    
            $products = Product::join('product_stores', 'product_stores.product_id', '=', 'products.id')
                ->where('product_stores.store_id', $storeId)
                ->when(!empty($product_ids),function($query)use($product_ids){$query->whereIn('products.id', $product_ids);})
                ->when($request->zero_balances == 2,function($query)use($request){
                    $query->where('product_stores.current_balance','<',0)->where('product_stores.current_balance','!=',0);
                })
                ->when($request->zero_balances == 1,function($query)use($request){
                    $query->where('product_stores.current_balance','>=',0);
                })
                ->when(!$request->zero_balances,function($query)use($request){
                    $query->where('product_stores.current_balance','>',0);
                })
                ->select('products.id','product_stores.store_id','product_stores.start_quantity','products.code as code','products.name_en','products.name_ar','products.min_quantity','products.max_quantity','products.reorder_quantity','product_stores.current_balance as store_current_balance')
                ->orderByRaw('CAST(code AS UNSIGNED) asc')
                ->get();
                
           return view('store::reports.store_balances',compact('products','stores','brands','product_categories','product_sup_categories'));
       
   }
   public function store_balances(Request $request){
       
        $stores=Store::get(['id','name_en','name_ar']);
         $brands=Brand::where('status',1)->get();
    $product_categories=ProductCategory::where('status',1)->where('brand_id',$request->brand)->get();
    $product_sup_categories=ProductSubCategory::where('status',1)->where('brand_id',$request->brand)->where('category_id',$request->product_category)->get();
    
       $product_ids=[];
        if($request->brand){
             $product_ids = Product::
            when($request->brand,function($query)use($request){$query->where('brand_id',$request->brand);})->
            when($request->product_category,function($query)use($request){$query->where('product_category_id',$request->product_category);})->
            when($request->product_sub_category,function($query)use($request){$query->where('product_sub_category_id',$request->product_sub_category);})
            ->pluck('id');
        }
        $storeId = $request->input('store_id');
       
    
          $products = Product::join('product_stores', 'product_stores.product_id', '=', 'products.id')
    ->where('product_stores.store_id', $storeId)
    ->when(!empty($product_ids), function ($query) use ($product_ids) {
        $query->whereIn('products.id', $product_ids);
    })
    ->select(
        'products.id',
        'product_stores.store_id',
        'product_stores.start_quantity',
        'products.code as code',
        'products.name_en',
        'products.name_ar',
        'products.min_quantity',
        'products.max_quantity',
        'products.reorder_quantity'
    )
    ->orderByRaw('CAST(code AS UNSIGNED) asc')
    ->get()
    ->map(function ($product) use ($request, $storeId) {
        // حساب الرصيد الحالي باستخدام `calculateTotalBalance`
        $product->store_current_balance = $this->calculateTotalBalance($product->id, $request->date ?? null, $storeId);
        return $product;
    })
    ->filter(function ($product) use ($request) {
        // تطبيق الفلترة بعد حساب الرصيد
        if ($request->zero_balances == 2) {
            return $product->store_current_balance < 0 && $product->store_current_balance != 0;
        } elseif ($request->zero_balances == 1) {
            return $product->store_current_balance >= 0;
        } elseif (!$request->zero_balances) {
            return $product->store_current_balance > 0;
        }
        return true; // Return all if no condition is met
    })
    ->values(); // إعادة فهرسة المصفوفة بعد الفلترة


                
               
                
                
                
           return view('store::reports.store_balances',compact('products','stores','brands','product_categories','product_sup_categories'));
       
   }
       public function calculateTotalBalance($product_id,$date_from,$store_id){
             $product_store=ProductStore::where('product_id',$product_id)->where('store_id',$store_id)->first();
             $start_balance = $product_store->start_quantity;
            $receive_item_details =StTransHead::join('st_trans_details','st_trans_heads.id','st_trans_details.st_trans_head_id')
            ->whereNull('st_trans_details.deleted_at')
          ->join('mov_descs', function ($join) {
                    $join->on('st_trans_heads.trans_type', '=', 'mov_descs.type')
                         ->on('st_trans_heads.type', '=', 'mov_descs.type_type')
                         ->whereIn('mov_descs.stock', [1, -1]); 
                })
                ->when(($date_from), function ($query) use ($date_from) {
                $query->where('st_trans_heads.date', '<=', Carbon::parse($date_from));
            })

            ->when($product_id,function($query)use($product_id){$query->where('st_trans_details.product_id',$product_id);})
            ->when($store_id, function($query) use ($store_id) {
                $query->where(function($query) use ($store_id) {
                    $query->where('st_trans_heads.store_id', $store_id)
                          ->orWhere(function($query) use ($store_id) {
                              $query->where('st_trans_heads.client_id', $store_id)
                                    ->where('st_trans_heads.vendor_or_store_type', 'Modules\\Store\\Entities\\Store');
                          });
                });
            })
    
            ->select('st_trans_heads.id','st_trans_heads.client_id','store_id','st_trans_heads.vendor_or_store_type','st_trans_heads.date as date','st_trans_heads.trans_type as type','st_trans_heads.client_type as client_type', 'st_trans_details.quantity as quantity', 'st_trans_heads.invoice_number as number')->orderBy('date','asc')->get();
            
            foreach($receive_item_details as $receive_item_detail){
                if($receive_item_detail->store_id == $store_id){
                     if($receive_item_detail->type == "receive_item" || $receive_item_detail->type == "return_invoice"){
                      $start_balance = $start_balance + $receive_item_detail->quantity;

                     }elseif($receive_item_detail->type =="return_item" || $receive_item_detail->type =="invoice"){
                     $start_balance = $start_balance - $receive_item_detail->quantity;

                     }
                     }else{

                        if($receive_item_detail->type == "return_item" || $receive_item_detail->type == "invoice"){
                         $start_balance = $start_balance + $receive_item_detail->quantity;

                         }elseif($receive_item_detail->type =="receive_item" || $receive_item_detail->type =="return_invoice"){
                         $start_balance = $start_balance - $receive_item_detail->quantity;

                         }
                        
                    }

                  }
                  
           

        
        return $start_balance;
      

       
      
       }

}
