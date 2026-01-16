<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Bundle extends Model
{

    protected $fillable = ['title_en','title_ar','short_desc_en','short_desc_ar','desc_ar','desc_en','price','image','status'];

    protected $table = "bundles";

}
