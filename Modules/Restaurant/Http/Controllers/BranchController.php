<?php

namespace Modules\Restaurant\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Restaurant\Entities\BranchDeliveryPlace;
use Modules\Restaurant\Entities\Branch;
use Modules\Admin\Entities\Region;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\MealPrice;
use Modules\Admin\Entities\Area;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Traits\StoreImageTrait;
use Auth;

class BranchController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
     
    public function show_clients_reviews()
    {
        return view('restaurant::clients_reviews.index');
    }
    
    public function index()
    {
        if(Auth::guard('admin')->user()->can('branches_show')){
            $package = app('package');
            $branchescount = Branch::count();
            if($package && $branchescount > $package->branches_count ){
                session()->put('branches_limit_exceeded', true);
            }
            $branches = Branch::all();
            return view('restaurant::branches.index',compact('branches'));
        }else{
            return view('errors.401');
        }
    }
    
    public function branches_active_all()
    {
        //$branches = Branch::update(['status' => 1]);
        Branch::whereNotNull('id')->update(['status' => 1]);

        return redirect()->route('branches.index');
    }
    
    public function branches_delivery_cost_all(Request $request)
    {
        $delivery_places = BranchDeliveryPlace::get();
        foreach($delivery_places as $delivery_place){
            $delivery_place->update(['delivery_cost' => $request->delivery_cost]);
        }
        return redirect()->back();
    }
    
    public function branches_busy_all(Request $request)
    {
        $branches = Branch::get();
        foreach($branches as $branch){
            $branch->update(['status' => 2,'busy_hours' => $request->input('busy_hours'),'busy_end_at' => date("Y-m-d H:i:s", strtotime("+".$request->input('busy_hours')." hours"))]);
        }
        return redirect()->back();
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        if(Auth::guard('admin')->user()->can('branches_create')){
            // $regions = Region::select('id','name_ar','name_en')->get();
            $package = app('package');
            $branchescount = Branch::count();
            if($package && $branchescount > $package->branches_count ){
                session()->put('branches_limit_exceeded', true);
            }
            $areas = Area::where('status',1)->select('id','name_ar','name_en','branch_id')->get();
            //dd($areas);
            return view('restaurant::branches.create',compact('areas'));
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
        $branch_data = $request->except('_token','places_areas_ids','places_delivery_cost');
        $branch_data['slug'] = \Str::slug($request->title_en);
        
        $branch = Branch::create($branch_data);
        
        $file_name = rand(11111,99999).'.svg';
        $filePathSvg = public_path('uploads/branches/qrcodes/'.$file_name);
        QrCode::size(300)->generate(route('QrMenu',[$branch->id,$branch->slug]), $filePathSvg);
        
        $branch->qr_code_img = $file_name;
        $branch->save();
        
        $places_areas_ids = $request->places_areas_ids;
        $places_delivery_cost = $request->places_delivery_cost;
        
        if($places_areas_ids != null && count($places_areas_ids) > 0 && $places_delivery_cost != null && count($places_delivery_cost) > 0){
            if(isset($places_delivery_cost[$key]) && $places_delivery_cost[$key] != '' && $places_delivery_cost[$key] != null && $place_area_id != '' && $place_area_id != null){
                foreach($places_areas_ids as $key => $place_area_id){
                    $branch_delivery = BranchDeliveryPlace::create([
                        'branch_id' => $branch->id,
                        // 'region_id' => $branch->region_id,
                        'area_id' => $place_area_id,
                        'delivery_cost' => $places_delivery_cost[$key],
                    ]);
                }
            }
        }
        
        $meals = Meal::with('getAllMealSizes')->get();
        foreach($meals as $meal){
            if($meal->has_sizes == 1 && count($meal->getAllMealSizes) > 0){
                foreach($meal->getAllMealSizes as $meal_size){
                    $meal_price = MealPrice::create([
                        'branch_id' => $branch->id,
                        'meal_id' => $meal->id,
                        'size_id' => $meal_size->size_id,
                        'price' => $meal_size->price,
                    ]);
                }
            }else{
                $meal_price = MealPrice::create([
                    'branch_id' => $branch->id,
                    'meal_id' => $meal->id,
                    'price' => $meal->price,
                ]);
            }
        }
        return redirect()->route('branches.index');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('restaurant::branches/show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(Auth::guard('admin')->user()->can('branches_edit')){
            // $regions = Region::select('id','name_ar','name_en')->get();
            
            $package = app('package');
            $branchescount = Branch::count();
            if($package && $branchescount > $package->branches_count ){
                session()->put('branches_limit_exceeded', true);
            }
            $areas = Area::select('id','name_ar','name_en','branch_id')->where('branch_id',$id)->get();

            $branch = Branch::with('getDeliveryPlaces')->findOrFail($id);
            //dd($branch->getDeliveryPlaces);
            return view('restaurant::branches.edit',compact('branch','areas'));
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
        $branch_data = $request->except('_token','places_regions_ids','places_areas_ids','places_delivery_cost');
        $branch_data['slug'] = \Str::slug($request->title_en);
        if($request->busy_hours){
            $branch_data['busy_end_at'] = date("Y-m-d H:i:s", strtotime("+".$request->input('busy_hours')." hours"));
        }
        
        $branch = Branch::findOrFail($id);
        $branch->update($branch_data);
        if($branch->qr_code_img != null && $branch->qr_code_img != ''){
            $this->verifyAndDeleteFile($branch->qr_code_img,'public/uploads/branches/qrcodes');
        }
        $file_name = rand(11111,99999).'.svg';
        $filePathSvg = public_path('uploads/branches/qrcodes/'.$file_name);
        QrCode::size(300)->generate(route('QrMenu',[$branch->id,$branch->slug]), $filePathSvg);
    
        $branch->qr_code_img = $file_name;
        $branch->save();
        
        $places_areas_ids = $request->places_areas_ids;
        $places_delivery_cost = $request->places_delivery_cost;
        BranchDeliveryPlace::where('branch_id',$branch->id)->delete();
        if($places_areas_ids != null && count($places_areas_ids) > 0 && $places_delivery_cost != null && count($places_delivery_cost) > 0){
            foreach($places_areas_ids as $key => $place_area_id){
                if(isset($places_delivery_cost[$key]) && $places_delivery_cost[$key] != '' && $places_delivery_cost[$key] != null && $place_area_id != '' && $place_area_id != null){
                    $branch_delivery = BranchDeliveryPlace::create([
                        'branch_id' => $branch->id,
                        // 'region_id' => $branch->region_id,
                        'area_id' => $place_area_id,
                        'delivery_cost' => $places_delivery_cost[$key],
                    ]);
                }
            }
        }
        return redirect()->route('branches.index');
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
            $m = Branch::findOrFail($id);
            $m->delete();
        }
        return redirect()->back();
    }
}
