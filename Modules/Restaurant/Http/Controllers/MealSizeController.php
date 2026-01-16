<?php

namespace Modules\Restaurant\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Restaurant\Entities\MealChoice;
use Modules\Restaurant\Entities\MealSubChoice;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\Choice;
use Modules\Restaurant\Entities\SubChoice;
use Modules\Restaurant\Entities\MenuSection;
use Modules\Restaurant\Entities\Size;
use Modules\Restaurant\Entities\MealSize;
use Modules\Restaurant\Entities\MealPrice;
use Modules\Restaurant\Entities\Branch;
use App\Traits\StoreImageTrait;
use Modules\Restaurant\Http\Requests\CreateMealSizeRequest;
use Auth;

class MealSizeController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        if(Auth::guard('admin')->user()->can('meal_sizes_show')){
            //dd($request->all());
            $meal = Meal::findOrFail($request->meal_id);
            $meal_sizes = MealSize::where('meal_id',$meal->id)->get();
            
            return view('restaurant::meal_sizes.index',compact('meal','meal_sizes'));
        }else{
            return view('errors.401');
        }
    }
    
    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create(Request $request)
    {
        if(Auth::guard('admin')->user()->can('meal_sizes_edit')){
            $meal = Meal::findOrFail($request->meal_id);
            $sizes = Size::where('status',1)->get();
            $branches = Branch::all();
            
            return view('restaurant::meal_sizes.create',compact('sizes','meal','branches'));
        }else{
            return view('errors.401');
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(CreateMealSizeRequest $request)
    {
        //
        $meal = Meal::findOrFail($request->meal_id);
        //dd($request->all());
        $meal_size_data = $request->except('branches_ids','branch_price*');
        //dd($meal_data);
        $meal_size = MealSize::create($meal_size_data);
        
        if($request->branches_ids != null && count($request->branches_ids) > 0){
            //$branches = Branch::all();
            foreach($request->branches_ids as $branch_id){
                if($request->has('branch_price'.$branch_id)){
                    $meal_price = MealPrice::create([
                        'branch_id' => $branch_id,
                        'meal_id' => $meal->id,
                        'size_id' => $meal_size->size_id,
                        'price' => $request->get('branch_price'.$branch_id),
                    ]);
                }
            }
        }
        return redirect()->route('meal_sizes.index',['meal_id' => $request->meal_id]);
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('restaurant::meals/show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(Request $request,$id)
    {
        if(Auth::guard('admin')->user()->can('meal_sizes_edit')){
            //dd($request->all(),$id);
            $meal = Meal::findOrFail($request->meal_id);
            $meal_size = MealSize::findOrFail($id);
            $sizes = Size::where('status',1)->get();
            $branches = Branch::all();
            
            $meal_prices = MealPrice::where('meal_id',$meal->id)->where('size_id',$meal_size->size_id)->pluck('price','branch_id');
            
            return view('restaurant::meal_sizes.edit',compact('meal_size','meal','branches','sizes','meal_prices'));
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
    public function update(CreateMealSizeRequest $request, $id)
    {
        //
        $meal = Meal::findOrFail($request->meal_id);
        $meal_size = MealSize::findOrFail($id);
        $meal_size_data = $request->all();
        $meal_size->update($meal_size_data);
        
        if($request->branches_ids != null && count($request->branches_ids) > 0){
            //$branches = Branch::all();
            MealPrice::where('meal_id',$meal->id)->where('size_id',$meal_size->size_id)->delete();
            foreach($request->branches_ids as $branch_id){
                if($request->has('branch_price'.$branch_id)){
                    $meal_price = MealPrice::create([
                        'branch_id' => $branch_id,
                        'meal_id' => $meal->id,
                        'size_id' => $meal_size->size_id,
                        'price' => $request->get('branch_price'.$branch_id),
                    ]);
                }
            }
        }
        return redirect()->route('meal_sizes.index',['meal_id' => $request->meal_id]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($ids)
    {
        //
        $ids = explode(',', $ids);
        if ($ids[0] == 'on') {
            unset($ids[0]);
        }
        foreach ($ids as $id) {
            $m = MealSize::findOrFail($id);
            $m->delete();
        }
        return redirect()->back();
    }
    
}
