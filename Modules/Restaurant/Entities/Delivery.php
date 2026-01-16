<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;

class Delivery extends Authenticatable implements JWTSubject
{
    use Notifiable;
    
    protected $table = 'delivery';
    protected $guard = 'delivery';
    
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
    
    protected $fillable = ['branch_id','phone','image','id_image','address','name', 'email', 'active','password','latitude','longitude','last_alive','alive','fees'];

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
    
    public function getBranch()
    {
        return $this->belongsTo(Branch::class,'branch_id','id');
    }
    
    public function getInDeliveryOrders()
    {
        return Order::where('delivery_id',$this->id)->where('status',7)->get();
    }
    
    public function trackDelivery()
    {
        return $this->hasMany(DeliveryTrack::class,'delivery_id','id');
    }
}
