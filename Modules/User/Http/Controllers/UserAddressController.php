<?php

namespace Modules\User\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Setting;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\Cart;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Entities\CartMeal;
use Modules\Restaurant\Entities\Size;
use Modules\Restaurant\Entities\Address;
use Modules\Restaurant\Entities\CartMealChoice;
use Modules\Restaurant\Entities\SubChoice;
use Modules\Restaurant\Entities\PaymentMethod;
use Modules\Restaurant\Entities\Order;
use Modules\Restaurant\Entities\OrderMeal;
use Modules\Restaurant\Entities\OrderMealChoice;

use Modules\Admin\Entities\Area;
use App\Models\User;
use App\Traits\WebsiteTrait;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Traits\StoreImageTrait;
use App;
use Auth;
use Modules\Website\Http\Requests\FinishOrderRequest;

class UserAddressController extends Controller
{
    use WebsiteTrait;
    use StoreImageTrait;
    
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function getarea(Request $request){
        return $area = Area::where('branch_id' , $request->branch_id)->where('status' , 1)->get();
    }
    
    public function index(Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        $user = Auth::user();
        
        $addresses = Address::where('user_id',$user->id)->orderBy('id','desc')->get();
        return view('user::'.$view_folder_name.'.user.addresses',compact('user','view_folder_name','addresses'));
    }
    
    public function create(Request $request)
    {
        
        $view_folder_name = $this->getViewFolderName($request);
        $branches = Branch::where('status',1)->get();

         $area = [];
            if(\Cookie::get('branch_id') !== null && in_array(\Cookie::get('branch_id'),$branches->pluck('id')->toArray())){
                // dd(\Cookie::get('branch_id'));
                $branch = Branch::find(\Cookie::get('branch_id'));
                if(\Cookie::get('area_id') !== null ){
                    $area = Area::find(\Cookie::get('area_id'));
                }
            }

        return view('user::'.$view_folder_name.'.user.create_address',compact('view_folder_name','area','branches'));
    }
    
    public function store(Request $request)
    {
        // return $request->all();
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'area_id' => 'required',
            'street' => 'required',
            'main_phone' => 'required',
            'phone' => 'required',
            'building_number' => 'nullable',
            'floor_number' => 'nullable',
            'apartment_number' => 'nullable',
            'special_sign' => 'nullable',
            'extra_info' => 'nullable',
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        if($validator->fails()) {
            session(['error_msg' => 'data updated failed']);
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $address_data = $request->except('_token');
        $address_data['user_id'] = $user->id;
        //dd($address_data);
        $address = Address::create($address_data);
        session(['msg' => 'address added successfully']);
        
        return redirect()->route('addresses.index');
    }
    
    public function edit($id,Request $request)
    {
        $address = Address::with('getArea')->findOrFail($id);
        $view_folder_name = $this->getViewFolderName($request);

        return view('user::'.$view_folder_name.'.user.edit_address',compact('view_folder_name','address'));
    }
    
    public function update($id,Request $request)
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'area_id' => 'required',
            'street' => 'required',
            'main_phone' => 'required',
            'phone' => 'required',
            'building_number' => 'nullable',
            'floor_number' => 'nullable',
            'apartment_number' => 'nullable',
            'special_sign' => 'nullable',
            'extra_info' => 'nullable',
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        if($validator->fails()) {
            session(['error_msg' => 'data updated failed']);
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $address = Address::findOrFail($id);
        $address_data = $request->except('_token','id');
        //dd($address_data);
        $address->update($address_data);
        session(['msg' => 'address added successfully']);
        
        return redirect()->route('addresses.index');
    }
    
    public function destroy($id)
    {
        $address = Address::findOrFail($id);
        $address->delete();
        //dd($address);
        return redirect()->back();
    }
}