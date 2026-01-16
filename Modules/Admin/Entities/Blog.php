<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{

    protected $fillable = ['title_en', 'title_ar', 'status','order_by','meta_desc','blog_category_id',
        'meta_key','description_en','description_ar','link','text_en','text_ar','image'];
    
    protected $table = 'blogs';
    
    public function category(){
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }
}
