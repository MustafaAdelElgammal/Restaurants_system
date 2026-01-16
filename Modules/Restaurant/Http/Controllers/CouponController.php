<?php

namespace Modules\Restaurant\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Auth;
use Modules\Restaurant\Entities\Coupon;
use Modules\Crm\Entities\UserSegmentation;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Http\Requests\CreateCouponRequest;

class CouponController extends Controller
{

    public function __construct()
    {
        //$this->middleware('permission:show_coupons');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        if(Auth::guard('admin')->user()->can('coupons_show')){
            $package = app('package');
            if($package->coupons_status == 0){
                return redirect()->back(); 
            }
            $coupons = Coupon::orderBy('id','desc')->get();
            return view('restaurant::coupons.index',compact('coupons'));
        }else{
            return view('errors.401');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        if(Auth::guard('admin')->user()->can('coupons_create')){
            $package = app('package');
            if($package->coupons_status == 0){
                return redirect()->back(); 
            }
            $branches = Branch::select('id','title_ar','title_en')->where('status',1)->get();
            $users_segmentations = UserSegmentation::all();
            
            return view('restaurant::coupons.create',compact('branches','users_segmentations'));
        }else{
            return view('errors.401');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateCouponRequest $request)
    {
        $data = $request->except('_token','branches');
        if ($request->branches){
            $data['branches_ids'] = implode(",", $request->branches);
        }
        $coupon = Coupon::create($data);
        
        return redirect()->route('coupons.index');
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        if(Auth::guard('admin')->user()->can('coupons_edit')){
            $package = app('package');
            if($package->coupons_status == 0){
                return redirect()->back(); 
            }
            $coupon = Coupon::find($id);
            $branches = Branch::select('id','title_ar','title_en')->where('status',1)->get();
            $users_segmentations = UserSegmentation::all();
            
            return view('restaurant::coupons.edit',compact('branches','coupon','users_segmentations'));
        }else{
            return view('errors.401');
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $coupon = Coupon::find($id);
        $data = $request->except('_token','branches');
        if ($request->branches){
            $data['branches_ids'] = implode(",", $request->branches);
        }else{
            $data['branches_ids'] = null;
        }
        $coupon->update($data);
        
        return redirect()->route('coupons.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($ids)
    {
        //
        $ids = explode(',', $ids);
        if ($ids[0] == 'on') {
            unset($ids[0]);
        }
        foreach ($ids as $id) {
            $m = Coupon::findOrFail($id);
            $m->delete();
        }
        return redirect()->back();
    }
}
