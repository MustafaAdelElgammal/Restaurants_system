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
use Auth;
use DB;

class MealController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
     
    public function index()
    {
        if(Auth::guard('admin')->user()->can('meals_show')){
            $meals = Meal::all();
            return view('restaurant::meals.index',compact('meals'));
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
        if(Auth::guard('admin')->user()->can('meals_create')){
            $menus = MenuSection::where('status',1)->get();
            $choices = Choice::select('id','title_ar','title_en')->where('status',1)->get();
            $sub_choices = SubChoice::select('id','title_ar','title_en','price','choice_id')->where('status',1)->get();
            $sub_choices = $sub_choices->groupBy('choice_id');
            //dd($sub_choices);
            $meals_cross = Meal::where('status',1)->where('type',2)->get();
            $meals_up = Meal::where('status',1)->where('type',1)->get();
            $branches = Branch::all();
            
            return view('restaurant::meals.create',compact('choices','sub_choices','menus','branches','meals_cross','meals_up'));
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
        //
        //dd($request->all());
        $meal_data = $request->only('title_ar','point','title_en','description_ar','description_en','order_by','price','menu_section_id','status','has_sizes','show_home','best_sales','type');
        $meal_data['slug'] = \Str::slug($request->title_en);
        $meal_data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/meals/source','public/uploads/meals/resize200','public/uploads/meals/resize800');
        //dd($meal_data);
        $meal_data['best_sales_image_ar'] = $this->verifyAndStoreImage($request,"best_sales_image_ar",'public/uploads/meals/source','public/uploads/meals/resize200','public/uploads/meals/resize800');
        $meal_data['best_sales_image_en'] = $this->verifyAndStoreImage($request,"best_sales_image_en",'public/uploads/meals/source','public/uploads/meals/resize200','public/uploads/meals/resize800');
        
        $meal = Meal::create($meal_data);
        if($request->meal_related_ids_cross != null && count($request->meal_related_ids_cross)){
            foreach($request->meal_related_ids_cross as $key => $meal_related_id){
                $related_meal = DB::table('meal_related')->insert([
                    'meal_id'=>$meal->id,
                    'related_meal_id'=>$meal_related_id,
                    'relation_type' => 2
                    ]);
            }
        }
        
        if($request->meal_related_ids_up != null && count($request->meal_related_ids_up)){
            foreach($request->meal_related_ids_up as $key => $meal_related_id){
                $related_meal = DB::table('meal_related')->insert([
                    'meal_id'=>$meal->id,
                    'related_meal_id'=>$meal_related_id,
                    'relation_type' =>1
                    ]);
            }
        }
        
        $meal_choices_ids = $request->choices_ids;
        $meal_choices_min = $request->choices_min;
        $meal_choices_max = $request->choices_max;
        $meal_choices_order = $request->choices_order;
        $unavaliable_branches_ids = $request->unavaliable_branches_ids;

        
        if($meal_choices_ids != null && count($meal_choices_ids) > 0 && $meal_choices_min != null && count($meal_choices_min) > 0 && $meal_choices_max != null && count($meal_choices_max) > 0){
            foreach($meal_choices_ids as $key => $meal_choice_id){
                $meal_choice = MealChoice::create([
                    'meal_id' => $meal->id,
                    'choice_id' => $meal_choice_id,
                    'min' => $meal_choices_min[$key],
                    'max' => $meal_choices_max[$key],
                    'order_by' => $meal_choices_order[$key],
                ]);
                if($request->has('sub_choices_'.$key)){
                    $meal_sub_choices = $request->get('sub_choices_'.$key);
                    if($meal_sub_choices != null && count($meal_sub_choices) > 0){
                        foreach($meal_sub_choices as $meal_sub_choice){
                            $meal_sub_choice = MealSubChoice::create([
                                'meal_choice_id' => $meal_choice->id,
                                'sub_choice_id' => $meal_sub_choice
                            ]);
                        }
                    }
                }
                
            }
        }
        
        if(! $meal->has_sizes && $request->branches_ids != null && count($request->branches_ids) > 0){
            //$branches = Branch::all();
            foreach($request->branches_ids as $branch_id){
                if($request->has('branch_price'.$branch_id)){
                    $meal_price = MealPrice::create([
                        'branch_id' => $branch_id,
                        'meal_id' => $meal->id,
                        'price' => $request->get('branch_price'.$branch_id),
                    ]);
                }
            }
        }
        if($unavaliable_branches_ids != null && $unavaliable_branches_ids != ' '){
            // foreach($unavaliable_branches_ids as $unavaliable_id ){
            //     DB::table('unavailable_meals_branches')->insert([
            //         'meal_id' => $meal->id,
            //         'branch_id' => $unavaliable_id
            //         ]);
            // }
            $meal->unavailableBranches()->sync($unavaliable_branches_ids);


        }
        return redirect()->route('meals.index');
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
    public function edit($id)
    {
        if(Auth::guard('admin')->user()->can('meals_edit')){
            $menus = MenuSection::where('status',1)->get();
            $choices = Choice::select('id','title_ar','title_en')->where('status',1)->get();
            $sub_choices = SubChoice::select('id','title_ar','title_en','price','choice_id')->where('status',1)->get();
            $sub_choices = $sub_choices->groupBy('choice_id');
            
            $meal = Meal::with('get_meal_choices','get_meal_choices.getMealSubChoice')->findOrFail($id);
            $related_meals_cross = Meal::where('id','!=',$meal->id)->where('type',2)->where('status',1)->get();
            $related_meals_up = Meal::where('id','!=',$meal->id)->where('type',1)->where('status',1)->get();

            $branches = Branch::all();
            
            $meal_prices = (! $meal->has_sizes)?MealPrice::where('meal_id',$meal->id)->whereNull('size_id')->pluck('price','branch_id'):[];
            //dd($meal);
            //dd($meal->getDeliveryPlaces);
            
            return view('restaurant::meals.edit',compact('choices','meal','sub_choices','branches','menus','meal_prices','related_meals_cross','related_meals_up'));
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
        //
        //dd($request->all());
        $meal_data = $request->only('title_ar','point','title_en','description_ar','description_en','order_by','price','menu_section_id','status','has_sizes','show_home','best_sales','type');
        $meal_data['slug'] = \Str::slug($request->title_en);
        $meal = Meal::findOrFail($id);
        $meal_data['image'] = $this->verifyAndUpdateImage($meal->image,$request,"image",'public/uploads/meals/source','public/uploads/meals/resize200','public/uploads/meals/resize800');
        $meal_data['best_sales_image_ar'] = $this->verifyAndUpdateImage($meal->best_sales_image_ar,$request,"best_sales_image_ar",'public/uploads/meals/source','public/uploads/meals/resize200','public/uploads/meals/resize800');
        $meal_data['best_sales_image_en'] = $this->verifyAndUpdateImage($meal->best_sales_image_en,$request,"best_sales_image_en",'public/uploads/meals/source','public/uploads/meals/resize200','public/uploads/meals/resize800');
        
        $meal->update($meal_data);
        
        $unavaliable_branches_ids = $request->unavaliable_branches_ids;
        $meal_choices_ids = $request->meal_choices_ids;
        $meal_old_choices_ids = $request->old_choices_ids;
        $meal_old_choices_min = $request->old_choices_min;
        $meal_old_choices_max = $request->old_choices_max;
        $meal_old_choices_order = $request->old_choices_order;
        
        if($meal_choices_ids != null && count($meal_choices_ids) > 0){
            foreach($meal_choices_ids as $key => $meal_choice_id){
                $meal_choice = MealChoice::find($meal_choice_id);
                
                $meal_choice->update([
                    'choice_id' => $meal_old_choices_ids[$key],
                    'min' => $meal_old_choices_min[$key],
                    'max' => $meal_old_choices_max[$key],
                    'order_by' => $meal_old_choices_order[$key],
                ]);
                if($request->has('old_sub_choices_'.$meal_choice_id)){
                    $meal_sub_choices = $request->get('old_sub_choices_'.$meal_choice_id);
                    MealSubChoice::where('meal_choice_id',$meal_choice_id)->delete();
                    if($meal_sub_choices != null && count($meal_sub_choices) > 0){
                        foreach($meal_sub_choices as $meal_sub_choice){
                            $meal_sub_choice = MealSubChoice::create([
                                'meal_choice_id' => $meal_choice->id,
                                'sub_choice_id' => $meal_sub_choice
                            ]);
                        }
                    }
                }
                
            }
        }
        
        $meal_choices_ids = $request->choices_ids;
        $meal_choices_min = $request->choices_min;
        $meal_choices_max = $request->choices_max;
        $meal_choices_order = $request->choices_order;
        
        if($request->meal_related_ids_cross != null && count($request->meal_related_ids_cross)){
            DB::table('meal_related')->where('meal_id',$meal->id)->where('relation_type',2)->delete();
            foreach($request->meal_related_ids_cross as $key => $meal_related_id){
                $related_meal = DB::table('meal_related')->insert([
                    'meal_id'=>$meal->id,
                    'related_meal_id'=>$meal_related_id,
                    'relation_type' => 2
                    ]);
            }
        }
        if($request->meal_related_ids_up != null && count($request->meal_related_ids_up)){
            DB::table('meal_related')->where('meal_id',$meal->id)->where('relation_type',1)->delete();
            foreach($request->meal_related_ids_up as $key => $meal_related_id){
                $related_meal = DB::table('meal_related')->insert([
                    'meal_id'=>$meal->id,
                    'related_meal_id'=>$meal_related_id,
                    'relation_type' => 1
                    ]);
            }
        }
        
        if($meal_choices_ids != null && count($meal_choices_ids) > 0 && $meal_choices_min != null && count($meal_choices_min) > 0 && $meal_choices_max != null && count($meal_choices_max) > 0){
            foreach($meal_choices_ids as $key => $meal_choice_id){
                $meal_choice = MealChoice::create([
                    'meal_id' => $meal->id,
                    'choice_id' => $meal_choice_id,
                    'min' => $meal_choices_min[$key],
                    'max' => $meal_choices_max[$key],
                    'order_by' => $meal_choices_order[$key],
                ]);
                if($request->has('sub_choices_'.$key)){
                    $meal_sub_choices = $request->get('sub_choices_'.$key);
                    if($meal_sub_choices != null && count($meal_sub_choices) > 0){
                        foreach($meal_sub_choices as $meal_sub_choice){
                            $meal_sub_choice = MealSubChoice::create([
                                'meal_choice_id' => $meal_choice->id,
                                'sub_choice_id' => $meal_sub_choice
                            ]);
                        }
                    }
                }
                
            }
        }
        
        if(! $meal->has_sizes && $request->branches_ids != null && count($request->branches_ids) > 0){
            //$branches = Branch::all();
            MealPrice::where('meal_id',$meal->id)->delete();
            foreach($request->branches_ids as $branch_id){
                if($request->has('branch_price'.$branch_id)){
                    $meal_price = MealPrice::create([
                        'branch_id' => $branch_id,
                        'meal_id' => $meal->id,
                        'price' => $request->get('branch_price'.$branch_id),
                    ]);
                }
            }
        }
        
        
        if($unavaliable_branches_ids != null && $unavaliable_branches_ids != ' '){
            // DB::table('unavailable_meals_branches')->where('meal_id',$meal_id)->delete();
            // foreach($unavaliable_branches_ids as $unavaliable_id ){
            //     DB::table('unavailable_meals_branches')->insert([
            //         'meal_id' => $meal->id,
            //         'branch_id' => $unavaliable_id
            //         ]);
            // }
             $meal->unavailableBranches()->sync($unavaliable_branches_ids);
        } else {
            $meal->unavailableBranches()->detach(); 
        }
        return redirect()->route('meals.index');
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
            $m = Meal::findOrFail($id);
            $this->verifyAndDeleteImage($m->id,'public/uploads/meals/source','public/uploads/meals/resize200','public/uploads/meals/resize800');
            $m->delete();
        }
        return redirect()->back();
    }
    
    public function meal_choice_delete(Request $request)
    {
        $meal_choice = MealChoice::findOrFail($request->mealChoiceId);
        $meal_choice->delete();
        
        return redirect()->back();
    }
    
}
