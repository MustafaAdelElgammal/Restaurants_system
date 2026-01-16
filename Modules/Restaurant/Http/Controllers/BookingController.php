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
use Modules\Restaurant\Entities\Booking;
use App\Traits\StoreImageTrait;

class BookingController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(Auth::guard('admin')->user()->can('Booking_show')){
            $admin = Auth::user();
            $Bookings = Booking::orderBy('id','desc')->get();
            return view('restaurant::Booking.index',compact('Bookings'));
        }else{
            return view('errors.401');
        }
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
        if(Auth::guard('admin')->user()->can('Booking_edit')){
            $Booking = Booking::find($id);
            return view('restaurant::Booking.edit',compact('Booking'));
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
        $Booking = Booking::find($id);
        $data = $request->except('_token','image');
        $data['image'] = $this->verifyAndUpdateImage($Booking->image,$request,"image",'public/uploads/Bookings/source','public/uploads/Bookings/resize200','public/uploads/Bookings/resize800');
        $Booking->update($data);
        return redirect()->route('Booking.index');

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try{
            $Booking = Booking::find($id);
            $path = public_path('uploads/Booking/source/' . $Booking->image);
            
            if(file_exists($path)){
                File::delete($path);
            }

            if($Booking->delete()){
                return redirect()->back();
            }

        }catch(\Exception $e){
            dd($e->getMessage());
        }

    }
}
