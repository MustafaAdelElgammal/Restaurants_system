<?php

namespace Modules\Crm\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\User;
use Modules\Restaurant\Entities\Order;
use Modules\Restaurant\Entities\OrderHistory;
use Modules\Restaurant\Entities\WalletTransactions;
use Modules\Financial\Entities\Atm;
use Modules\Admin\Entities\SendingNotifications;
use Modules\Admin\Entities\SendingSms;
use Modules\Admin\Entities\FormUser;
use App\DataTables\CRMUsersDataTable;
use Modules\Crm\Entities\UserSegmentation;
use Auth;
use Carbon\Carbon;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function Customers(CRMUsersDataTable $dataTable){
        if(Auth::guard('admin')->user()->can('users_show')){
            $users_segmentations = UserSegmentation::orderBy('id','desc')->get();
            return $dataTable->render('crm::CustomerProfile.index',compact('users_segmentations'));
        }else{
            return view('errors.401');
        }
    } 
    public function CustomerProfile(Request $request,$id)
    {
        if(Auth::guard('admin')->user()->can('Atm_show')){
            $user = User::find($id);
            
            $counts = Order::where('user_id', $user->id)
                        ->where('created_at', '>=', now()->subMonths(3))
                        ->selectRaw("
                            count(case when order_type = 'delivery' then 1 end) as delivery,
                            count(case when order_type = 'dine_in' then 1 end) as dine_in,
                            count(case when order_type = 'pickup' then 1 end) as pickup,
                            count(*) as total_orders,
                            sum(case when status = 4 then net_price else 0 end) as total_price
                        ")
                        ->first();
            
            $delivery_count = $counts->delivery;
            $dine_in_count  = $counts->dine_in;
            $pickup_count   = $counts->pickup;
            $total_orders   = $counts->total_orders;
            $total_price   = $counts->total_price;
            
            $orders = Order::where('user_id',$user->id)->where('created_at', '>=', now()->subMonths(3))->orderby('id','desc')->get();
            $orders_history = OrderHistory::where('user_id',$user->id)->where('created_at', '<', now()->subMonths(3))->get();
            $SendingNotifications = SendingNotifications::where('user_id',$user->id)->where('status',1)->get();
            $SendingSms = SendingSms::where('user_id',$user->id)->where('status',1)->get();
            $FormUsers = FormUser::where('phone',$user->mobile)->get();
            $WalletTransactions = WalletTransactions::where('user_id' ,$user->id )->get(); 
            // dd($SendingNotifications,$SendingSms,$total_orders,$total_price,$delivery_count,$dine_in_count,$pickup_count,$counts,$user,$orders_history);
            return view('crm::CustomerProfile.Customer', compact('WalletTransactions','FormUsers','delivery_count','dine_in_count','pickup_count','total_orders','total_price','orders','orders_history','SendingNotifications','SendingSms','orders_history', 'user'));
        }else{
            return view('errors.401');
        }
    }

   
}
