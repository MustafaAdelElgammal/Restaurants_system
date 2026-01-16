<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Production\Entities\RecipeHead;
use Modules\Production\Entities\RecipeDetail;
use Modules\Erp\Entities\AccTransactionType;
use Modules\Erp\Entities\Company;
use Modules\Erp\Entities\Branch;
use Modules\Store\Entities\Product;
use Modules\Store\Entities\Brand;
use Modules\ReceivableAndPayable\Entities\Client;
use Modules\Store\Entities\Unit;
use Modules\Store\Entities\Store;
class RecipeHeadController extends Controller
{
   public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware(['permission:show_recipe_head|add_recipe_head|update_recipe_head|delete_recipe_head']);


    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if (!auth('admin')->user()->can('show_recipe_head')) {
            return redirect()->back();
        }
        $recipe_heads = RecipeHead::
            when(request()->input('date_from'), function ($query) {
                $query->where('date', '>=', Carbon::parse(request()->input('date_from'))); })
            ->when(request()->input('date_to'), function ($query) {
                $query->where('date', '<=', Carbon::parse(request()->input('date_to'))); })
            ->orderBy('date', 'desc')->orderBy('invoice_number', 'desc')->get();
        return view('production::recipe_heads.index', compact('recipe_heads'));
    }


    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        if (!auth('admin')->user()->can('add_recipe_head')) {
            return redirect()->back();
        }
        $companies = Company::where('status', 1)->get();
        $branches = Branch::where('status', 1)->get();
        $products_head = Product::where('status', 1)->whereIn('type',['product','intermediate_product'])->get();
        $products = Product::where('status', 1)->get();
        $units = Unit::where('status', 1)->get();
        $stores = Store::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();
        $latest_number = 1;
        $latest = RecipeHead::latest()->first();
        if ($latest) {
            $latest_number = $latest->invoice_number + 1;
        }
        return view('production::recipe_heads.create', compact('brands','latest_number', 'stores', 'units', 'companies', 'branches', 'products_head','products'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
  public function store(Request $request)
    {
       
        
       
        try {
         
           
            $recipe_head = new RecipeHead();
            $recipe_head->invoice_number = $request->invoice_number;
            $recipe_head->company_id = $request->company_id_head;
            $recipe_head->branch_id = $request->branch_id_head;
            $recipe_head->product_id = $request->product_id_head;
            $recipe_head->exceeding_percentage_type = $request->exceeding_percentage_type;
            $recipe_head->exceeding_percentage = $request->exceeding_percentage;
            $recipe_head->minimum_production = $request->minimum_production;
            $recipe_head->unit_id = $request->unit_id_head;
            $recipe_head->date = $request->date_head;
            $recipe_head->note = $request->note_head;
            // $recipe_head->status = $request->status_head;
            $recipe_head->save();
            foreach ($request->product_id as $key => $product_id) {
                $recipe_detail = new RecipeDetail();
                $recipe_detail->product_id = explode(",", $request->product_id[$key])[0];
                $recipe_detail->product_type = explode(",", $request->product_type[$key])[0];
                $recipe_detail->unit_id = $request->unit_id[$key];
                $recipe_detail->quantity = $request->quantity[$key];
                $recipe_detail->note = $request->note[$key] != null ? $request->note[$key] : null;
                $recipe_detail->recipe_head_id = $recipe_head->id;
                $recipe_detail->save();
            }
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
        $brands = Brand::where('status', 1)->get();
        $recipe_head = RecipeHead::with('recipe_details')->where('id', $id)->first();
        return view('production::recipe_heads.edit', compact('brands', 'units', 'recipe_head', 'companies', 'branches', 'products_head','products'));
    }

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
        $recipe_head = RecipeHead::findOrFail($id);
            $recipe_head->invoice_number = $request->invoice_number;
            $recipe_head->company_id = $request->company_id_head;
            $recipe_head->branch_id = $request->branch_id_head;
            $recipe_head->product_id = $request->product_id_head;
            $recipe_head->exceeding_percentage_type = $request->exceeding_percentage_type;
            $recipe_head->exceeding_percentage = $request->exceeding_percentage;
            $recipe_head->minimum_production = $request->minimum_production;
            $recipe_head->unit_id = $request->unit_id_head;
            $recipe_head->date = $request->date_head;
            $recipe_head->note = $request->note_head;
            // $recipe_head->status = $request->status_head;
            $recipe_head->save();
            $ids_array=[];
            foreach ($request->product_id as $key => $product_id) {
                $recipe_detail = RecipeDetail::find($request->id[$key]);
                if (!$recipe_detail) {
                    $recipe_detail = new RecipeDetail();
                }
                $recipe_detail->product_id = explode(",", $request->product_id[$key])[0];
                $recipe_detail->product_type = explode(",", $request->product_type[$key])[0];
                $recipe_detail->unit_id = $request->unit_id[$key];
                $recipe_detail->quantity = $request->quantity[$key];
                $recipe_detail->note = $request->note[$key] != null ? $request->note[$key] : null;
                $recipe_detail->recipe_head_id = $recipe_head->id;
                $recipe_detail->save();
                $ids_array[]=$recipe_detail->id;
            }


        RecipeDetail::where('recipe_head_id',$recipe_head->id)->whereNotIn('id',$ids_array)->delete();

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
        $recipe_head = RecipeHead::findOrFail($id);


        $recipe_head->delete();

        return redirect()->route('admin.recipe_heads.index')->with([
            'message' => 'Deleted successfully',
        ]);
    }
    public function getProductByType(Request $request){
        $products = [];
        $products = Product::select('id','code','name_en','name_ar','unit_id')->where('type',$request->type)->get();
        return response()->json(['products'=>$products],200);
    }
}
