<?php

namespace Modules\Store\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Modules\Admin\Entities\Company;
use Modules\Store\Entities\Brand;
use Modules\Store\Entities\Unit;
use Modules\Store\Entities\ProductCategory;
use Modules\Store\Entities\ProductSubCategory;
// use Modules\ReceivableAndPayable\Entities\StTransDetail;
// use Modules\ReceivableAndPayable\Entities\StTransHead;
use App\Traits\AutoIncrementCode;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    use HasFactory,SoftDeletes,LogsActivity;
 public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logOnly(['*'])
        ->logOnlyDirty() // Only log changed attributes
        ->dontSubmitEmptyLogs();
    }

       protected $guarded = [];
    //   protected $appends = ['total_balance'];
            protected $casts = [
            'image' => 'array',
        ];
    public function status()
    {
        return $this->status ? __('admin.Active') : __('admin.Inactive');
    }
     public function company(){
        return $this->belongsTo(Company::class,'company_id');
    }
     public function Brand(){
        return $this->belongsTo(Brand::class,'brand_id');
    }
     public function unit(){
        return $this->belongsTo(Unit::class,'unit_id');
    }
    public function product_category(){
        return $this->belongsTo(ProductCategory::class,'product_category_id');
    }
    public function product_sub_category(){
        return $this->belongsTo(ProductSubCategory::class,'product_sub_category_id');
    }
      public function stores(): BelongsToMany
    {
        return $this->belongsToMany(Store::class);
    }
      public function product_stores()
    {
        return $this->hasMany(ProductStore::class,'product_id');
    }
    //   public function st_trans_details(){
    //     return $this->hasMany(StTransDetail::class,'product_id');
    // }
    // protected static function newFactory()
    // {
    //     return \Modules\Store\Database\factories\ProductFactory::new();
    // }
    public function product_stores_quantity(){
        return ProductStore::where('product_id',$this->id)->sum('start_quantity');
    }
    // public function getTotalBalanceAttribute()
    // {
    //     return $this->current_balance + $this->product_stores->sum('start_quantity');
    // }
    
    // public function getTotalBalance($store_id=null){
    //     $product_id = $this->id;
    //       $receive_item_details =StTransHead::join('st_trans_details','st_trans_heads.id','st_trans_details.st_trans_head_id')
    //   ->where('st_trans_heads.type' ,'!=', 'purchases')
    // ->where('st_trans_details.deleted_at', null)
    //   ->when($product_id,function($query)use($product_id){$query->where('st_trans_details.product_id',$product_id);})
    //   ->when($store_id, function($query) use ($store_id) {
    //         $query->where(function($query) use ($store_id) {
    //             $query->where('st_trans_heads.store_id', $store_id)
    //                   ->orWhere(function($query) use ($store_id) {
    //                       $query->where('st_trans_heads.client_id', $store_id)
    //                             ->where('st_trans_heads.vendor_or_store_type', 'Modules\\Store\\Entities\\Store');
    //                   });
    //         });
    //     })

    //   ->select('st_trans_heads.id','st_trans_heads.client_id','store_id','st_trans_heads.vendor_or_store_type','st_trans_heads.date as date','st_trans_heads.trans_type as type','st_trans_heads.client_type as client_type', 'st_trans_details.quantity as quantity', 'st_trans_heads.invoice_number as number')->orderBy('date','asc')->get();
    //       $start_balance=0;$sum_debit=0;$sum_credit=0;$sum_diff=0;$diff=0;
    //       $store_id_array = [];
    //       $store_id_array[]=$store_id;
    //               foreach($receive_item_details as $receive_item_detail){
    //                  if(in_array($receive_item_detail->store_id,$store_id_array)){
    //                  if($receive_item_detail->type == "receive_item" || $receive_item_detail->type == "return_invoice"){
    //                   $diff = $start_balance + $receive_item_detail->quantity;
    //                   $sum_debit +=$receive_item_detail->quantity;
                      
    //                  }elseif($receive_item_detail->type =="return_item" || $receive_item_detail->type =="invoice"){
    //                  $diff = $start_balance - $receive_item_detail->quantity;
    //                   $sum_credit +=$receive_item_detail->quantity;
                      
    //                  }
    //                  }else{

    //                     if($receive_item_detail->type == "return_item" || $receive_item_detail->type == "invoice"){
    //                      $diff = $start_balance + $receive_item_detail->quantity;
    //                       $sum_debit +=$receive_item_detail->quantity;
                          
    //                      }elseif($receive_item_detail->type =="receive_item" || $receive_item_detail->type =="return_invoice"){
    //                      $diff = $start_balance - $receive_item_detail->quantity;
    //                       $sum_credit +=$receive_item_detail->quantity;
                          
    //                      }
                        
    //                 }
    //                   $sum_diff +=$diff;
    //                     $start_balance =$diff;
                        
    //               }
    //             //   dd($receive_item_details);
    //             // if($store_id){
    //             //     $start_balance = $sum_credit - $sum_debit ;
                    
    //             // }else{
    //             //     $start_balance = $sum_debit - $sum_credit;
                    
    //             // }
    //             return $start_balance;
       
         
       
      
    //   }
       
    // public function calculateTotalBalance(){
    //     $product_id=$this->id;
    //     $start_balance=0;
    //     $stores = Store::get();
    //     foreach($stores as $store){
    //          $start_balance=0;
    //         $receive_item_details =StTransHead::join('st_trans_details','st_trans_heads.id','st_trans_details.st_trans_head_id')
    //         ->where('st_trans_details.deleted_at', null)
    //         ->where('st_trans_heads.type' ,'!=', 'purchases')
    //       ->join('mov_descs', function ($join) {
    //                 $join->on('st_trans_heads.trans_type', '=', 'mov_descs.type')
    //                      ->on('st_trans_heads.type', '=', 'mov_descs.type_type')
    //                      ->whereIn('mov_descs.stock', [1, -1]); // Remove the '=' from whereIn
    //             })

    //         ->when($product_id,function($query)use($product_id){$query->where('st_trans_details.product_id',$product_id);})
    //         ->when($store->id, function($query) use ($store) {
    //             $query->where(function($query) use ($store) {
    //                 $query->where('st_trans_heads.store_id', $store->id)
    //                       ->orWhere(function($query) use ($store) {
    //                           $query->where('st_trans_heads.client_id', $store->id)
    //                                 ->where('st_trans_heads.vendor_or_store_type', 'Modules\\Store\\Entities\\Store');
    //                       });
    //             });
    //         })
    
    //         ->select('st_trans_heads.id','st_trans_heads.client_id','store_id','st_trans_heads.vendor_or_store_type','st_trans_heads.date as date','st_trans_heads.trans_type as type','st_trans_heads.client_type as client_type', 'st_trans_details.quantity as quantity', 'st_trans_heads.invoice_number as number')->orderBy('date','asc')->get();
    //         foreach($receive_item_details as $receive_item_detail){
    //             if($receive_item_detail->store_id == $store->id){
    //                  if($receive_item_detail->type == "receive_item" || $receive_item_detail->type == "return_invoice"){
    //                   $start_balance = $start_balance + $receive_item_detail->quantity;

    //                  }elseif($receive_item_detail->type =="return_item" || $receive_item_detail->type =="invoice"){
    //                  $start_balance = $start_balance - $receive_item_detail->quantity;

    //                  }
    //                  }else{

    //                     if($receive_item_detail->type == "return_item" || $receive_item_detail->type == "invoice"){
    //                      $start_balance = $start_balance + $receive_item_detail->quantity;

    //                      }elseif($receive_item_detail->type =="receive_item" || $receive_item_detail->type =="return_invoice"){
    //                      $start_balance = $start_balance - $receive_item_detail->quantity;

    //                      }
                        
    //                 }

    //               }
                  
    //         $product_store = ProductStore::where('store_id',$store->id)->where('product_id',$product_id)->first();
    //         if($product_store){
    //         $start_balance += $product_store->start_quantity;
    //         $product_store->current_balance = $start_balance;
    //         $product_store->save();
                
    //         }

    //     }
      
    //         return 1;
         
       
      
    //   }
       
        
    
}
