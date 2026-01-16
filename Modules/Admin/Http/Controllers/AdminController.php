<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Admin;
use Hash;
use DB;
use Image;
use Auth;
use Modules\Admin\Entities\Country;
use Modules\Admin\Entities\Region;
use Modules\Admin\Entities\Blog;
use Modules\Admin\Entities\BlogCategory;
use Modules\Admin\Entities\JobTitle;
use Modules\Restaurant\Entities\Choice;
use Modules\Restaurant\Entities\Offer;
use Modules\Restaurant\Entities\Size;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\Service;
use Modules\Restaurant\Entities\Coupon;
use Modules\Restaurant\Entities\MenuSection;
use Modules\Restaurant\Entities\PaymentMethod;
use Modules\Restaurant\Entities\Order;
use Modules\Restaurant\Entities\OrderMeal;
use Modules\Restaurant\Entities\Ad;
use Modules\Admin\Entities\Slideshow;
use Modules\Admin\Entities\Area;
use Modules\Admin\Entities\Page;
use Modules\Admin\Entities\Forms;
use Modules\Admin\Entities\FormQuestion;
use Modules\Financial\Entities\FinancialBox;
use Modules\Financial\Entities\FinancialTransfer;
use Modules\Financial\Entities\FinancialOperation;
use Modules\Financial\Entities\Expenses;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Spatie\Permission\Models\Role;


class AdminController extends Controller
{
    public function admin_profile()
    {
        $admin = Auth::guard('admin')->user();
        $FinancialBoxs = FinancialBox::where('admin_id','!=' , $admin->id)->where('status',1)->get();

        $FinancialTransfers = FinancialTransfer::where('to_admin_id',$admin->id)->get();
        
        return view('admin::admin_profile',compact('FinancialTransfers','FinancialBoxs'));
    }
    public function admin_financial_transfer(Request $request){
        // return $request->all();
        $admin = Auth::guard('admin')->user();
        $FinancialBox = FinancialBox::where('admin_id' , $admin->id)->first();

        if($FinancialBox->balance >= $request->amount){
            $ToFinancialBox = FinancialBox::find($request->to_financal_box_id);
            $FinancialTransfer = FinancialTransfer::create([
                'admin_id' => $admin->id,
                'financal_box_id' => $FinancialBox->id,
                'to_admin_id' => $ToFinancialBox->admin_id,
                'to_financal_box_id' => $ToFinancialBox->id,
                'amount' => $request->amount,
                'status' => 'Pending',
                ]);
            
             return redirect()->back();
        }
        
        return redirect()->back();

        // return redirect()->route('dashBoard');
    }
    
    public function admin_update_transfer(Request $request,$id){
        
        $admin = Auth::guard('admin')->user();
        $FinancialTransfer =FinancialTransfer::find($id);
        $FinancialBox = FinancialBox::where('admin_id', $FinancialTransfer->admin_id)->first();
        $ToFinancialBox = FinancialBox::where('admin_id', $FinancialTransfer->to_admin_id)->first();
        $data = $request->all();
        
        if($request->status == 'Accept'){
            $FinancialBox->balance  -= $FinancialTransfer->amount;
            $ToFinancialBox->balance  += $FinancialTransfer->amount;
            
            $FinancialOperation = FinancialOperation::create([
                'operation_id'=> $FinancialTransfer->id,
                'operation_type' =>'transfer',
                'payment_type' =>'cash',
                'type' =>'outcome',
                'value'=>$FinancialTransfer->amount,
                'balance' =>$FinancialBox->balance,
                'admin_id'=>$admin->id,
                'financal_box_id'=>$FinancialBox->id,
            ]);
            $ToFinancialOperation = FinancialOperation::create([
                'operation_id'=> $FinancialTransfer->id,
                'operation_type' =>'transfer',
                'payment_type' =>'cash',
                'type' =>'income',
                'value' => $FinancialTransfer->amount,
                'balance' =>$ToFinancialBox->balance,
                'admin_id'=>$admin->id,
                'financal_box_id'=>$ToFinancialBox->id
            ]);
            $FinancialBox->save();
            $ToFinancialBox->save();
        }
        $FinancialTransfer->status = $request->status;
        $FinancialTransfer->save();
        
        //dd($admin);
        $admin->update($data);
        
        return redirect()->route('dashBoard');
    }
    
    
    public function admin_profile_update(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|string|email|max:255|unique:admins,email,'.$admin->id,
            'phone' => 'required|max:15|unique:admins,phone,'.$admin->id,
        ]);

        if($validator->fails()) {
            //dd($validator);
            //session(['error_msg' => 'data updated failed']);
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        $data = $request->all();
        
        //dd($admin);
        $admin->update($data);
        
        return redirect()->route('dashBoard');
    }
    
    public function admin_change_password(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        
        $validator = Validator::make($request->all(), [
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if($validator->fails()) {
            //dd($validator);
            //session(['error_msg' => 'data updated failed']);
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        if(Hash::check($request->current_password, $admin->password)){
            //dd();
            $admin->update([
                'password' => Hash::make($request->password)
            ]);
            //session(['msg' => 'data updated successfully']);
            
            return redirect()->route('dashBoard'); 
        }else{
            //dd('ddd');
            return redirect()->back()->withErrors(['current_password' => 'current password does not match']);
        }
    }
    
    public function getPendingOrderNotifications(Request $request){
        $order = Order::where('status',0);
        $pendingorder =  $order->take(10)->get();
        $pendingordercount =  $order->count();
        return response()->json([
            'orders' => $pendingorder,
            'count' => $pendingordercount,
        ]);

    }
    
    public function dashboard()
    {
        // $usersCount = User::count();
        // $countriesCount = Country::count();
        // $regionsCount = Region::count();


        // $usersCountDaily = User::whereDay('created_at', Carbon::now()->day)->count();
        // $countriesCountDaily = Country::whereDay('created_at', Carbon::now()->day)->count();
        // $regionsCountDaily = Region::whereDay('created_at', Carbon::now()->day)->count();


        // $usersCountMonthly = User::whereMonth('created_at', Carbon::now()->month)->count();
        // $countriesCountMonthly = Country::whereMonth('created_at', Carbon::now()->month)->count();
        // $regionsCountMonthly = Region::whereMonth('created_at', Carbon::now()->month)->count();

        // $usersCountYearly = User::whereYear('created_at', Carbon::now()->year)->count();
        // $countriesCountYearly = Country::whereYear('created_at', Carbon::now()->year)->count();
        // $regionsCountYearly = Region::whereYear('created_at', Carbon::now()->year)->count();
        
        
        $total_order = Order::whereDate('created_at', Carbon::today())->count();
        $total_expenses = Expenses::whereDate('created_at', Carbon::today())->sum('amount');
        
        $revenue_delivered = Order::where('status',4)->whereDate('created_at', Carbon::today())->sum('net_price');
        $newuser_today = Order::select('user_id')->whereDate('created_at', Carbon::today())->groupBy('user_id')
                                ->havingRaw('COUNT(*) = 1')->count();

        $total_order_in_delivery = Order::where('status',7)->whereDate('created_at', Carbon::today())->count();  
        
        $days = collect(range(0, 6))
                ->map(fn($i) => Carbon::now()->subDays($i)->format('d M'))
                ->reverse()
                ->values() 
                ->toArray(); 
            
        $orderCounts = collect(range(0, 6))
                ->map(fn($i) => Order::whereDate('created_at', Carbon::now()->subDays($i))->count())
                ->reverse()
                ->values()
                ->toArray();
                
                
         $startOfThisWeek = Carbon::now()->startOfWeek();
            $endOfThisWeek   = Carbon::now()->endOfWeek();
        
            $startOfLastWeek = Carbon::now()->subWeek()->startOfWeek();
            $endOfLastWeek   = Carbon::now()->subWeek()->endOfWeek();
            
            $thisWeekSales = Order::where('status', 4)
                ->whereBetween('created_at', [$startOfThisWeek, $endOfThisWeek])
                ->sum('total_price');
        
            $lastWeekSales = Order::where('status', 4)
                ->whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])
                ->sum('total_price');
        
            $thisWeekOrders = Order::where('status', 4)
                ->whereBetween('created_at', [$startOfThisWeek, $endOfThisWeek])
                ->count();
        
            $lastWeekOrders = Order::where('status', 4)
                ->whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])
                ->count();
        
            $salesDifference = $thisWeekSales - $lastWeekSales;
            $ordersDifference = $thisWeekOrders - $lastWeekOrders;
        
            $salesPercentage = $lastWeekSales > 0 ? ($salesDifference / $lastWeekSales) * 100 : 0;
            $ordersPercentage = $lastWeekOrders > 0 ? ($ordersDifference / $lastWeekOrders) * 100 : 0;        
                    

        
        $branches = Branch::where('status',1)->get();
        $order_data = Order::select('branch_id',DB::raw('COUNT(*) as order_today'),DB::raw('SUM(net_price) as revenue_delivered'))
                            ->where('status', 4)->whereBetween('created_at', [Carbon::now()->subDays(7), Carbon::now()])->groupBy('branch_id')->get()->keyBy('branch_id'); 
                            
        $expenses_data = Expenses::select('branch_id',DB::raw('COUNT(*) as expenses_today'),DB::raw('SUM(amount) as expenses_amount'))
                            ->whereBetween('created_at', [Carbon::now()->subDays(7), Carbon::now()])->groupBy('branch_id')->get()->keyBy('branch_id'); 
                            
        $Top5meals = OrderMeal::select('meal_id', DB::raw('COUNT(*) as count_meal') ,DB::raw('sum(total_price) as price'))->whereHas('getOrder', function($query) {
                                    $query->where('status', 4)->whereBetween('created_at', [Carbon::now()->subDays(7), Carbon::now()]);
                                })->groupBy('meal_id')->with('getMeal')->orderByDesc('count_meal')->orderByDesc('price')->limit(5)->get();  
                                
        $less5meals = OrderMeal::select('meal_id', DB::raw('COUNT(*) as count_meal') ,DB::raw('sum(total_price) as price'))->whereHas('getOrder', function($query) {
                                    $query->where('status', 4)->whereBetween('created_at', [Carbon::now()->subDays(7), Carbon::now()]);
                                })->groupBy('meal_id')->with('getMeal')->orderBy('count_meal', 'asc')->orderBy('price', 'asc')->limit(5)->get();
                                
        // $meals = Meal::where('status',1)->get();                        
        //  return $less5meals;                            
        $branch_analysis = [];
        
        foreach ($branches as $branch) {
            if($branch->pickup_status == 1){
               $status = 'active';
            }elseif($branch->pickup_status == 2){
               $status = 'busy';
            }else{
                $status = 'inactive';
            }   
            $branch_analysis[$branch->id] = [
                'branch_name' => $branch->title_ar,
                'order_today' => $order_data[$branch->id]->order_today ?? 0,
                'revenue_delivered' => $order_data[$branch->id]->revenue_delivered ?? 0,
                'expenses_today' => $expenses_data[$branch->id]->expenses_today ?? 0,
                'expenses_amount' => $expenses_data[$branch->id]->expenses_amount ?? 0,
                'branch_status' => $status,
            ];
        }
        // return $branch_analysis[2]['branch_name'];


        return view('admin::index', compact('total_order','thisWeekSales', 'lastWeekSales','total_expenses',
                                            'thisWeekOrders', 'lastWeekOrders','salesPercentage', 'ordersPercentage','days','orderCounts','revenue_delivered',
                                            'newuser_today','total_order_in_delivery','branches','branch_analysis','Top5meals','less5meals'));
    }
    
    public function change_status_all(Request $request)
    {
        //dd($request->all());
        foreach ($request->ids as $x) {
            if($request->model == 'choices'){
                $update = Choice::findOrFail($x);
            }
            if($request->model == 'users'){
                $update = User::findOrFail($x);
            }
            if($request->model == 'pages'){
                $update = Page::findOrFail($x);
            }
            if($request->model == 'blog_categories'){
                $update = BlogCategory::findOrFail($x);
            }
            if($request->model == 'blogs'){
                $update = Blog::findOrFail($x);
            }
            if($request->model == 'JobTitle'){
                $update = JobTitle::findOrFail($x);
            }
            if($request->model == 'services'){
                $update = Service::findOrFail($x);
            }
            if($request->model == 'sizes'){
                $update = Size::findOrFail($x);
            }
            if($request->model == 'regions'){
                $update = Region::findOrFail($x);
            }
            if($request->model == 'areas'){
                $update = Area::findOrFail($x);
            }
            if($request->model == 'offers'){
                $update = Offer::findOrFail($x);
            }
            if($request->model == 'meals'){
                $update = Meal::findOrFail($x);
            }
            if($request->model == 'menu_sections'){
                $update = MenuSection::findOrFail($x);
            }
            if($request->model == 'coupons'){
                $update = Coupon::findOrFail($x);
            }
            if($request->model == 'ads'){
               $update = Ad::findOrFail($x);
            }
            if($request->model == 'payment_methods'){
                $update = PaymentMethod::findOrFail($x);
            }
            if($request->model == 'slideshow'){
                $update = Slideshow::findOrFail($x);
            }
            if($request->model == 'Forms'){
                $update = Forms::findOrFail($x);
            }
            if($request->model == 'FormQuestion'){
                $update = FormQuestion::findOrFail($x);
            }
            
            if ($update->status == 0) {
                $update->status = 1;
                $update->save();
            }
            else {
                $update->status = 0;
                $update->save();
            }
        }
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */

    public function index()
    {
        if(Auth::guard('admin')->user()->can('admins_show')){
            $admins = Admin::all();
            $Branches = Branch::where('status',1)->get();
            return view('admin::admins.index', compact('admins','Branches'));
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
        if(Auth::guard('admin')->user()->can('admins_create')){
            $roles = Role::get();
            $Branches = Branch::where('status',1)->get();
            return view('admin::admins.create', compact('roles','Branches'));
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
        $data = $request->except(['_token', 'password']);
        $admin = new Admin;
        $data['password'] = Hash::make($request->password);
        $admin->create($data);

        if ($request->role){
            $roles=$request->role;
            foreach ($roles as $role) {
                $admin->assignRole($role);
            }
        }
        return redirect()->route('admins.index');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(Auth::guard('admin')->user()->can('admins_edit')){
            $admin = Admin::find($id);
            $roles = Role::get();
            $Branches = Branch::where('status',1)->get();
            $userRoles = $admin->roles->pluck('name') ->toArray();
    
            return view('admin::admins.edit', compact('admin', 'roles', 'userRoles','Branches'));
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
        $data = $request->except(['_token', 'password']);
        //dd($data);
        if ($request->password != null && $request->password != '') {
            $data['password'] = Hash::make($request->password);
        }
        $admin = Admin::find($id);
        $admin->update($data);
        if ($request->has('role')){
            $admin->syncRoles([]);
            $roles=$request->role;
            foreach ($roles as $role) {
                $admin->assignRole($role);
            }
        }
//        DB::table('role_user') -> where('user_id',$admin -> id) -> delete();
//        if($request -> roles != null){
//            foreach ($request -> roles as $id) {
//                $role = Role::find($id);
//                $admin->attachRole($role);
//            }
//        }
        return redirect()->route('admins.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $cat = Admin::find($id);
        $cat->delete();
        return redirect()->back();
    }
}
