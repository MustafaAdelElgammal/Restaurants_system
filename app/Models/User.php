<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Modules\Restaurant\Entities\WalletTransactions;
use Modules\Crm\Entities\UserSegmentation;
use Modules\Restaurant\Entities\Order;
use DB;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;
    
    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password','mobile','image','device_token','social','social_id','status','balance','device_type','device_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
    public function checkSegmentation($segmentation)
    {
        if($segmentation != null && $segmentation != ''){
            if($segmentation->type == 'new_users'){
                return ($this->new_user == 1);
            }else{
                $ordersQuery = Order::where('user_id',$this->id)->whereIn('status',[1,3,4,7,8]);
                
                if($segmentation->type == 'orders_count'){
                    $orders_count = $ordersQuery->where('created_at','>=',date('Y-m-d',strtotime((' -'.$segmentation->days_count.' days'))))
                        ->select(DB::raw('count(*) as orders_count'))->value('orders_count');
                    //dd('orders_count',$orders_count);    
                    return ($orders_count >= $segmentation->type_value);
                }elseif($segmentation->type == 'total_orders_amount'){
                    $total_orders_amount = $ordersQuery->where('created_at','>=',date('Y-m-d',strtotime((' -'.$segmentation->days_count.' days'))))
                        ->select(DB::raw('sum(net_price) as total_orders_amount'))->value('total_orders_amount');
                    //dd('total_orders_amount',$total_orders_amount);    
                    return ($total_orders_amount != null && $total_orders_amount >= $segmentation->type_value);
                }else{
                    $last_order_date = $ordersQuery->select(DB::raw('max(created_at) as last_order_date'))->value('last_order_date');
                    //dd('last_order_date',$last_order_date);    
                    return ($last_order_date != null && $last_order_date < date('Y-m-d',strtotime((' -'.$segmentation->days_count.' days'))));
                }
            }
        }
    }
    
    public static function applySegmentation($segmentation_id)
    {
        $segmentation = UserSegmentation::find($segmentation_id);
        
        $usersQuery = null;
        if($segmentation != null && $segmentation != ''){
            if($segmentation->type == 'new_users'){
                $usersQuery = User::where('new_user',1);
            }else{
                $usersQuery = User::join('orders','user_id','=','users.id');
                
                if($segmentation->type == 'orders_count'){
                    $usersQuery->whereIn('status',[1,3,4,7,8])
                        ->where('created_at','>=',date('Y-m-d',strtotime((' -'.$segmentation->days_count.' days'))))
                        ->select('users.*',DB::raw('count(*) as orders_count'))
                        ->groupBy('user_id')
                        ->having('orders_count','>=',$segmentation->type_value);
                }elseif($segmentation->type == 'total_orders_amount'){
                    $usersQuery->whereIn('status',[1,3,4,7,8])
                        ->where('created_at','>=',date('Y-m-d',strtotime((' -'.$segmentation->days_count.' days'))))
                        ->select('users.*',DB::raw('sum(net_price) as total_orders_amount'))
                        ->groupBy('user_id')
                        ->having('total_orders_amount','>=',$segmentation->type_value);
                }else{
                    $usersQuery->whereIn('status',[1,3,4,7,8])
                        ->select('users.*',DB::raw('max(created_at) as last_order_date'))
                        ->groupBy('user_id')
                        ->having('last_order_date','<',date('Y-m-d',strtotime((' -'.$segmentation->days_count.' days'))));
                }
            }
        }
        return $usersQuery;
    }
    
    public function getBalance()
    {
        $plus = WalletTransactions::select(DB::raw('sum(points) as total_points,sum(balance) as total_balance'))->where('user_id',$this->id)->where('status','won')->first();
        $minus = WalletTransactions::select(DB::raw('sum(points) as total_points,sum(balance) as total_balance'))->where('user_id',$this->id)->where('status','Withdrow')->first();
        
        $this->total_points = (int)($plus->total_points - $minus->total_points);
        $this->total_balance = ($plus->total_balance - $minus->total_balance);
    }
}
