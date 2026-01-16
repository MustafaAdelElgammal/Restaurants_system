<?php

namespace Modules\Restaurant\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Auth;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\MenuSection;
use Modules\Restaurant\Entities\Offer;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Http\Requests\CreateOfferRequest;
use Modules\Crm\Entities\UserSegmentation;
use Webp;
use File;
use App\Traits\StoreImageTrait;

class OfferController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        //
        if(Auth::guard('admin')->user()->can('offers_show')){
            $admin = Auth::user();
            $offers = Offer::orderBy('id','desc')->get();
    
            return view('restaurant::offers.index',compact('offers'));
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
        //
        if(Auth::guard('admin')->user()->can('offers_create')){
            $menu_sections = MenuSection::select('id','title_ar','title_en')->where('status',1)->get();
            $meals = Meal::select('id','title_ar','title_en')->where('status',1)->get();
            $branches = Branch::select('id','title_ar','title_en')->where('status',1)->get();
            $users_segmentations = UserSegmentation::all();
            
            return view('restaurant::offers.create',compact('menu_sections','meals','branches','users_segmentations'));
        }else{
            return view('errors.401');
        }
    }
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(CreateOfferRequest $request)
    {
        //
        $data = $request->except('_token','menu_sections','meals','total_order_price','image','branches','user_segment_id','order_status');
        if($request->type == 'total_order_price'){
            $data['total_order_price'] = $request->total_order_price;
            $data['user_segment_id'] = $request->user_segment_id;
            $data['order_status'] = $request->order_status;
            
            if ($request->menu_sections){
                $data['menu_section_ids'] = implode(",", $request->menu_sections);
            }
        }elseif($request->type == 'specific_menu_sections'){
            if ($request->menu_sections){
                $data['menu_section_ids'] = implode(",", $request->menu_sections);
            }
        }elseif($request->type == 'specific_meals'){
            if ($request->meals){
                $data['meals_ids'] = implode(",", $request->meals);
            }
        }else{
            
        }
            
        if ($request->branches){
            $data['branches_ids'] = implode(",", $request->branches);
        }
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/offers/source','public/uploads/offers/resize200','public/uploads/offers/resize800');
        
        $offer = Offer::create($data);
        
        return redirect()->route('offers.index');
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
        //
        if(Auth::guard('admin')->user()->can('offers_edit')){
            $offer = Offer::find($id);
            $menu_sections = MenuSection::select('id','title_ar','title_en')->where('status',1)->get();
            $meals = Meal::select('id','title_ar','title_en')->where('status',1)->get();
            $offer_menu_sections = explode(',', $offer->menu_section_ids);
            $offer_meals = explode(',', $offer->meals_ids);
            $branches = Branch::select('id','title_ar','title_en')->where('status',1)->get();
            $users_segmentations = UserSegmentation::all();
            
            return view('restaurant::offers.edit',compact('offer_menu_sections','offer_meals','menu_sections','meals','offer','branches','users_segmentations'));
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
    public function update(CreateOfferRequest $request, $id)
    {
        //
        //return $request->all();
        $offer = Offer::find($id);
        $data = $request->except('_token','menu_sections','meals','total_order_price','image','branches','user_segment_id','order_status');
        
        if($request->type == 'total_order_price'){
            $data['total_order_price'] = $request->total_order_price;
            $data['user_segment_id'] = $request->user_segment_id;
            $data['order_status'] = $request->order_status;
            
            if ($request->menu_sections){
                $data['menu_section_ids'] = implode(",", $request->menu_sections);
            }else{
                $data['menu_section_ids'] = null;
            }
        }elseif($request->type == 'specific_menu_sections'){
            
            $data['total_order_price'] = null;
            $data['user_segment_id'] = null;
            $data['order_status'] = null;
            
            if ($request->menu_sections){
                $data['menu_section_ids'] = implode(",", $request->menu_sections);
            }
        }elseif($request->type == 'specific_meals'){
            
            $data['total_order_price'] = null;
            $data['user_segment_id'] = null;
            $data['order_status'] = null;
            $data['menu_section_ids'] = null;
            
            if ($request->meals){
                $data['meals_ids'] = implode(",", $request->meals);
            }
        }else{
            $data['total_order_price'] = null;
            $data['user_segment_id'] = null;
            $data['order_status'] = null;
            $data['menu_section_ids'] = null;
            $data['meals_ids'] = null;
        }
        
        if ($request->branches){
            $data['branches_ids'] = implode(",", $request->branches);
        }else{
            $data['branches_ids'] = null;
        }
        $data['image'] = $this->verifyAndUpdateImage($offer->image,$request,"image",'public/uploads/offers/source','public/uploads/offers/resize200','public/uploads/offers/resize800');
        
        $offer->update($data);
        
        return redirect()->route('offers.index');

    }


    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try{
            $offer = Offer::find($id);
            $path = public_path('uploads/offers/source/' . $offer->image);
            $resize200_path = public_path('uploads/offers/resize200/' . $offer->image);
            $resize88_path = public_path('uploads/offers/resize800/' . $offer->image);
            if(file_exists($path)){
                File::delete($path);
                File::delete($resize200_path);
                File::delete($resize88_path);
            }

            if($offer->delete()){
                return redirect()->back();
            }

        }catch(\Exception $e){
            dd($e->getMessage());
        }

    }

}
