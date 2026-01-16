<?php

namespace Modules\Restaurant\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Image;
use Auth;
use DB;
use Webp;
use File;
use Modules\Restaurant\Entities\PaymentMethod;
use App\Traits\StoreImageTrait;
use Modules\Restaurant\Http\Requests\CreatePaymentMethodRequest;

class PaymentMethodController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(Auth::guard('admin')->user()->can('payment_methods_show')){
            $admin = Auth::user();
            $payment_methods = PaymentMethod::orderBy('id','desc')->get();
            return view('restaurant::payment_methods.index',compact('payment_methods'));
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
        /*if(Auth::guard('admin')->user()->can('payment_methods_create')){
            return view('restaurant::payment_methods.create');
        }else{
            return view('errors.401');
        }*/
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(CreatePaymentMethodRequest $request)
    {
        /*$data = $request->except('_token','image');
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/payment_methods/source','public/uploads/payment_methods/resize200','public/uploads/payment_methods/resize800');
        
        $ad = PaymentMethod::create($data);
        
        return redirect()->route('payment_methods.index');*/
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
        if(Auth::guard('admin')->user()->can('payment_methods_edit')){
            $payment_method = PaymentMethod::find($id);
            return view('restaurant::payment_methods.edit',compact('payment_method'));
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
    public function update(CreatePaymentMethodRequest $request, $id)
    {
        //
        $payment_method = PaymentMethod::find($id);
        $data = $request->except('_token','image');
        $data['image'] = $this->verifyAndUpdateImage($payment_method->image,$request,"image",'public/uploads/payment_methods/source','public/uploads/payment_methods/resize200','public/uploads/payment_methods/resize800');
        $payment_method->update($data);
        return redirect()->route('payment_methods.index');

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try{
            $payment_method = PaymentMethod::find($id);
            $path = public_path('uploads/payment_methods/source/' . $payment_method->image);
            $resize200_path = public_path('uploads/payment_methods/resize200/' . $payment_method->image);
            $resize88_path = public_path('uploads/payment_methods/resize800/' . $payment_method->image);
            if(file_exists($path)){
                File::delete($path);
                File::delete($resize200_path);
                File::delete($resize88_path);
            }

            if($payment_method->delete()){
                return redirect()->back();
            }

        }catch(\Exception $e){
            dd($e->getMessage());
        }

    }
}
