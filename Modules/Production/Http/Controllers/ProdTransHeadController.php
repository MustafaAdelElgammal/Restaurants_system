<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Production\Entities\RecipeHead;
use Modules\Production\Entities\RecipeDetail;
use Modules\Production\Entities\ProdTransHead;
use Modules\Production\Entities\ProdTransDetail;
use Modules\Erp\Entities\AccTransactionType;
use Modules\Erp\Entities\Company;
use Modules\Erp\Entities\Branch;
use Modules\Store\Entities\Product;
use Modules\Store\Entities\Brand;
use Modules\ReceivableAndPayable\Entities\Client;
use Modules\Store\Entities\Unit;
use Modules\Store\Entities\Store;
use DB;
class ProdTransHeadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware(['permission:show_prod_trans_head|add_prod_trans_head|update_prod_trans_head|delete_prod_trans_head']);


    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if (!auth('admin')->user()->can('show_prod_trans_head')) {
            return redirect()->back();
        }
        $prod_trans_heads = ProdTransHead::
            when(request()->input('date_from'), function ($query) {
                $query->where('date', '>=', Carbon::parse(request()->input('date_from'))); })
            ->when(request()->input('date_to'), function ($query) {
                $query->where('date', '<=', Carbon::parse(request()->input('date_to'))); })
            ->orderBy('date', 'desc')->orderBy('invoice_number', 'desc')->get();
        return view('production::prod_trans_heads.index', compact('prod_trans_heads'));
    }


    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        if (!auth('admin')->user()->can('add_prod_trans_head')) {
            return redirect()->back();
        }
        $companies = Company::where('status', 1)->get();
        $branches = Branch::where('status', 1)->get();
        $products = Product::where('status', 1)->get();
        $units = Unit::where('status', 1)->get();
        $stores = Store::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();
        $latest_number = 1;
        $latest = ProdTransHead::latest()->first();
        if ($latest) {
            $latest_number = $latest->invoice_number + 1;
        }
        return view('production::prod_trans_heads.create', compact('brands','latest_number', 'stores', 'units', 'companies', 'branches', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
  public function store(Request $request)
    {
       
        
       
        try {
            $latest = ProdTransHead::latest()->first();
            if ($latest) {
                $latest_number = $latest->invoice_number + 1;
            }else{
                $latest_number = 1;
            }
           
            $prod_trans_head = new ProdTransHead();
            $prod_trans_head->invoice_number = $latest_number;
            $prod_trans_head->company_id = $request->company_id_head;
            $prod_trans_head->branch_id = $request->branch_id_head;
            $prod_trans_head->product_id = $request->product_id_head;
            $prod_trans_head->production_required = $request->production_required;
            $prod_trans_head->unit_id = $request->unit_id_head;
            $prod_trans_head->date = $request->date_head;
            $prod_trans_head->note = $request->note_head;
            // $prod_trans_head->status = $request->status_head;
            $prod_trans_head->save();
            foreach ($request->product_id as $key => $product_id) {
                $prod_trans_detail = new ProdTransDetail();
                $prod_trans_detail->product_id = explode(",", $request->product_id[$key])[0];
                $prod_trans_detail->product_type = explode(",", $request->product_type[$key])[0];
                $prod_trans_detail->unit_id = $request->unit_id[$key];
                $prod_trans_detail->quantity = $request->quantity[$key];
                $prod_trans_detail->note = $request->note[$key] != null ? $request->note[$key] : null;
                $prod_trans_detail->prod_trans_head_id = $prod_trans_head->id;
                $prod_trans_detail->save();
            }
            //end foreach
            

        } catch (\Illuminate\Database\QueryException $e) {
            // Handle the exception
            dd($e);
        }

        return redirect()->route('admin.prod_trans_heads.index')->with([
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
        $prod_trans_head = ProdTransHead::find($id);
        $companies = Company::where('status', 1)->get();
        $branches = Branch::where('status', 1)->get();
        $products = Product::where('status', 1)->get();
        $units = Unit::where('status', 1)->get();
        $stores = Store::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();
        
      
        return view('production::prod_trans_heads.edit', compact('prod_trans_head','brands', 'stores', 'units', 'companies', 'branches', 'products'));    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
         if (empty($request->product_id) && $request->product_id == null) {
            return redirect()->back()->with([
                'message' => __('you should add atleast one transaction details '),
            ]);
        }
        $prod_trans_head = ProdTransHead::findOrFail($id);
            $prod_trans_head->invoice_number = $request->invoice_number;
            $prod_trans_head->company_id = $request->company_id_head;
            $prod_trans_head->branch_id = $request->branch_id_head;
            $prod_trans_head->product_id = $request->product_id_head;
            $prod_trans_head->production_required = $request->production_required;
            $prod_trans_head->unit_id = $request->unit_id_head;
            $prod_trans_head->date = $request->date_head;
            $prod_trans_head->note = $request->note_head;
            // $prod_trans_head->status = $request->status_head;
            $prod_trans_head->save();
            $ids_array=[];
            foreach ($request->product_id as $key => $product_id) {
                $prod_trans_detail = ProdTransDetail::find($request->id[$key]);
                if (!$prod_trans_detail) {
                    $prod_trans_detail = new ProdTransDetail();
                }
                $prod_trans_detail->product_id = explode(",", $request->product_id[$key])[0];
                $prod_trans_detail->product_type = explode(",", $request->product_type[$key])[0];
                $prod_trans_detail->unit_id = $request->unit_id[$key];
                $prod_trans_detail->quantity = $request->quantity[$key];
                $prod_trans_detail->note = $request->note[$key] != null ? $request->note[$key] : null;
                $prod_trans_detail->prod_trans_head_id = $prod_trans_head->id;
                $prod_trans_detail->save();
                $ids_array[]=$prod_trans_detail->id;
            }


        ProdTransDetail::where('prod_trans_head_id',$prod_trans_head->id)->whereNotIn('id',$ids_array)->delete();

        return redirect()->route('admin.prod_trans_heads.index')->with([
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
        $prod_trans_head = ProdTransHead::findOrFail($id);


        $prod_trans_head->delete();

        return redirect()->route('admin.recipe_heads.index')->with([
            'message' => 'Deleted successfully',
        ]);
    }
    
     public function getRecipeDetails(Request $request){
        
        $products = Product::where('status', 1)->get();
        $units = Unit::where('status', 1)->get();
        $product_id_head = $request->product_id_head;
        $production_required = $request->production_required;
        // $prod_trans_head = ProdTransHead::where('product_id',$product_id_head)->first();
        // dd($prod_trans_head);
        $recipe_details = RecipeDetail::with(['recipe_head','product','unit'])
        ->whereHas('recipe_head',function($query)use($product_id_head){
            $query->where('product_id',$product_id_head);
        })
        ->select('recipe_head_id','product_id','note','unit_id','quantity')
        ->get();
        // dd($recipe_details);
        return view('production::prod_trans_heads.recipe_details',compact('recipe_details','units','products','production_required'))->render();
    }
}
