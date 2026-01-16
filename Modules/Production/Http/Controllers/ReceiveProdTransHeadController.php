<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Production\Entities\ReceiveProdTransHead;
use Modules\Production\Entities\ProdTransHead;
use Modules\Production\Entities\ReceiveProdTransDetail;
use Modules\Erp\Entities\AccTransactionType;
use Modules\Erp\Entities\Company;
use Modules\Erp\Entities\Branch;
use Modules\Store\Entities\Product;
use Modules\Store\Entities\Brand;
use Modules\ReceivableAndPayable\Entities\Client;
use Modules\Store\Entities\Unit;
use Modules\Store\Entities\Store;
use Modules\Store\Entities\ReceiveItem;
use Modules\Store\Entities\ReceiveItemDetail;
use Modules\Production\Entities\ProdTransDetail;
use Modules\Store\Entities\ProductStore;

class ReceiveProdTransHeadController extends Controller
{
   public function __construct()
    {
        $this->middleware('auth:admin');
        //$this->middleware(['permission:show_recipe_prod_head|add_recipe_prod_head|update_recipe_prod_head|delete_recipe_prod_head']);


    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        // if (!auth('admin')->user()->can('show_recipe_prod_head')) {
        //     return redirect()->back();
        // }
        $recipe_prod_heads = ReceiveProdTransHead::
            when(request()->input('date_from'), function ($query) {
                $query->where('date', '>=', Carbon::parse(request()->input('date_from'))); })
            ->when(request()->input('date_to'), function ($query) {
                $query->where('date', '<=', Carbon::parse(request()->input('date_to'))); })
            ->orderBy('date', 'desc')->orderBy('invoice_number', 'desc')->get();
        return view('production::recipe_product_heads.index', compact('recipe_prod_heads'));
    }


    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        // if (!auth('admin')->user()->can('add_recipe_prod_head')) {
        //     return redirect()->back();
        // }
        $companies = Company::where('status', 1)->get();
        $branches = Branch::where('status', 1)->get();
        $products_head = Product::where('status', 1)->whereIn('type',['product','intermediate_product'])->get();
        $products = Product::where('status', 1)->get();
        $units = Unit::where('status', 1)->get();
        $stores = Store::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();
        $prodcutTrans = ProdTransHead::pluck('invoice_number','id')->toArray();
        $latest_number = 1;
        $latest = ReceiveProdTransHead::latest()->first();
        if ($latest) {
            $latest_number = $latest->invoice_number + 1;
        }
        return view('production::recipe_product_heads.create', compact('brands','latest_number', 'stores', 'units', 'companies', 'branches', 'products_head','products','prodcutTrans'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
  public function store(Request $request)
    {
        try {
            $recipe_head = new ReceiveProdTransHead();
            $recipe_head->invoice_number = $request->invoice_number;
            $recipe_head->company_id = $request->company_id_head;
            $recipe_head->branch_id = $request->branch_id_head;
            $recipe_head->date = $request->date_head;
            $recipe_head->store_id = $request->store_id_head;
            $recipe_head->prodcut_trans_id = $request->prodcut_trans_id;
            $recipe_head->quantity = $request->quantity;
            $recipe_head->actual_quantity = $request->actual_quantity;
            $recipe_head->deviation = $request->deviation;
            $recipe_head->note = $request->note_head;
            $recipe_head->code = $request->code;
            $ProdTransHead = ProdTransHead::find($request->prodcut_trans_id);
            $recipe_head->product_id = $ProdTransHead->product_id;
            $recipe_head->unit_id = $ProdTransHead->unit_id;

            // $recipe_head->status = $request->status_head;
            $recipe_head->save();
            $getLastNumber = ReceiveItem::orderBy('id','desc')->first();
            $add = new ReceiveItem();
            $add->invoice_number = $getLastNumber->invoice_number + 1;
            $add->date = $request->date_head;
            $add->note = $request->note_head;
            $add->company_id = $request->company_id_head;
            $add->branch_id = $request->branch_id_head;
            $add->store_id = $request->store_id_head;
            $add->vendor_or_store_id = $request->store_id_head;
            $add->vendor_or_store_type = 'Modules\Store\Entities\Store';
            $add->type = 'receive_item';
            $add->to_type = 'store';
            $add->save();
            $receive_item_detail = new ReceiveItemDetail();
            $receive_item_detail->serial=$add->invoice_number;
            $receive_item_detail->product_id=$recipe_head->product_id;
            $receive_item_detail->unit_id=$recipe_head->unit_id;
            $receive_item_detail->quantity=$recipe_head->actual_quantity;
            $receive_item_detail->note=$add->note;
            $receive_item_detail->receive_item_id=$add->id;
            $receive_item_detail->save();
            
            $recipe_head = ReceiveProdTransHead::find($recipe_head->id);
            $recipe_head->receive_Item_id = $add->id;
            $recipe_head->save();
            //end foreach
            

        } catch (\Illuminate\Database\QueryException $e) {
            // Handle the exception
            dd($e);
        }

        return redirect()->route('admin.recipe_heads.index')->with([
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
        return view('production::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
          if (!auth('admin')->user()->can('update_st_trans_head')) {
            return redirect()->back();
        }
        $companies = Company::where('status', 1)->get();
        $branches = Branch::where('status', 1)->get();
        $products_head = Product::where('status', 1)->whereIn('type',['product','intermediate_product'])->get();
        $products = Product::where('status', 1)->get();
        $units = Unit::where('status', 1)->get();
        $stores = Store::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();
        $recipe_head = ReceiveProdTransHead::where('id', $id)->first();
        $prodcutTrans = ProdTransHead::pluck('invoice_number','id')->toArray();
        return view('production::recipe_product_heads.edit', compact('recipe_head','brands', 'stores', 'units', 'companies', 'branches', 'products_head','products','prodcutTrans'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        
        //dd($request->all());
            $recipe_head = ReceiveProdTransHead::find($id);
            $recipe_head->invoice_number = $request->invoice_number;
            $recipe_head->company_id = $request->company_id_head;
            $recipe_head->branch_id = $request->branch_id_head;
            $recipe_head->date = $request->date_head;
            $recipe_head->store_id = $request->store_id_head;
            $recipe_head->prodcut_trans_id = $request->prodcut_trans_id;
            $recipe_head->quantity = $request->quantity;
            $recipe_head->actual_quantity = $request->actual_quantity;
            $recipe_head->deviation = $request->deviation;
            $recipe_head->note = $request->note_head;
            $recipe_head->code = $request->code;
            $ProdTransHead = ProdTransHead::find($request->prodcut_trans_id);
            $recipe_head->product_id = $ProdTransHead->product_id;
            $recipe_head->unit_id = $ProdTransHead->unit_id;

            // $recipe_head->status = $request->status_head;
            $recipe_head->save();
            
            $add = ReceiveItem::find($recipe_head->receive_Item_id);
            $add->date = $request->date_head;
            $add->note = $request->note_head;
            $add->company_id = $request->company_id_head;
            $add->branch_id = $request->branch_id_head;
            $add->store_id = $request->store_id_head;
            $add->vendor_or_store_id = $request->store_id_head;
            $add->vendor_or_store_type = 'Modules\Store\Entities\Store';
            $add->type = 'receive_item';
            $add->to_type = 'store';
            $add->save();
            
            $receive_item_detail = ReceiveItemDetail::where('receive_item_id',$add->id)->first();
            $receive_item_detail->serial=$add->invoice_number;
            $receive_item_detail->product_id=$recipe_head->product_id;
            $receive_item_detail->unit_id=$recipe_head->unit_id;
            $receive_item_detail->quantity=$recipe_head->actual_quantity;
            $receive_item_detail->note=$add->note;
            $receive_item_detail->save();
            

        return redirect()->route('admin.recipe_heads.index')->with([
            'message' => 'Updated successfully',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
         if (!auth('admin')->user()->can('delete_st_trans_head')) {
            return redirect()->back();
        }
        $recipe_head = ReceiveProdTransHead::findOrFail($id);


        $recipe_head->delete();

        return redirect()->route('admin.recipe_heads.index')->with([
            'message' => 'Deleted successfully',
        ]);
    }
    public function product_budget_report(Request $request){
        $products_head = Product::where('status', 1)->whereIn('type',['product','intermediate_product'])->get();
        $stores = Store::where('status', 1)->get();
        $required_produced = 0;
        $ProdTransDetail = [];
        if($request->has('product_id_head')){
            $prod_trans_heads = ProdTransHead::where('product_id',$request->product_id_head)->first();
            $ProdTransDetail = ($prod_trans_heads)?ProdTransDetail::where('prod_trans_head_id',$prod_trans_heads->id)->get():[];
            //dd($prod_trans_heads,$ProdTransDetail);
            foreach($ProdTransDetail as $ProdTD){
                if($request->store_id){
                    $ProdTD['storeQuantity'] = ProductStore::whereIN('store_id',$request->store_id)->where('product_id',$ProdTD->product_id)->sum('start_quantity') + $ProdTD->product->current_balance;
                }else{
                    $ProdTD['storeQuantity'] = ProductStore::where('product_id',$ProdTD->product_id)->sum('start_quantity') + $ProdTD->product->current_balance;
                }
            }
            $required_produced =  ($prod_trans_heads)?($request->required_produced / $prod_trans_heads->production_required):0;
        }
        return view('production::recipe_product_heads.product_budget_report', compact('stores', 'products_head','ProdTransDetail','required_produced'));
    }
    public function getProductByType(Request $request){
        $products = [];
        $products = Product::select('id','code','name_en','name_ar','unit_id')->where('type',$request->type)->get();
        return response()->json(['products'=>$products],200);
    }
    public function getproductTrans(Request $request){
        //dd($request->all());
        $product = ProdTransHead::find($request->id);
        $data = ['name' => $product->product->name_ar,'code'=>$product->product->code,'unit'=>$product->unit->name_ar,'production_required'=>$product->production_required];
        return response()->json($data,200);
    }
}
