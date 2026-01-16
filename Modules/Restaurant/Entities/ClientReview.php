<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;

class ClientReview extends Model {

    protected $connection = 'mysql';
    protected $fillable = ['branch_id','client_name','client_phone','cleanliness','service_speed','food_quality','hospitality',
        'worker_appearance','general_atmosphere','place_design','temperature','ordered_received','visit_count','friends_suggestion',
        'ordered_meal','client_email','client_birth_date','client_address','comment'];
        
    protected $table = 'client_reviews';

    public function getBranch()
    {
        return $this->belongsTo(Branch::class,'branch_id','id');
    }

}
