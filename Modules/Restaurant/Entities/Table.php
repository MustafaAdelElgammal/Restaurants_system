<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;


class Table extends Model
{

    protected $fillable = ['name','status','hall','persons_count','branch_id'];

    protected $table = "table";
    
    public function Branch()
    {
        return $this->belongsTo('Modules\Restaurant\Entities\Branch','branch_id','id');
    }
}
