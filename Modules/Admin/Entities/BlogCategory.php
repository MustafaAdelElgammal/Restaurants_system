<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{

    protected $fillable = ['title_en', 'title_ar', 'status','order_by','meta_desc','meta_key'];
    
    protected $table = 'blog_categories';
    
    public function getBlogs()
    {
        
    }
}
