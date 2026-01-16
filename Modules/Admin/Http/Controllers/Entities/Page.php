<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Entities\PageContent as PageContent;

class Page extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'text', 'status','lang_id','head_key'];
    protected $table = 'content_head';
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\PageFactory::new();
    }
    
    public function getContent()
    {
        return $this->hasMany(PageContent::class,'content_head_id','id')->where('status',1)->orderBy('order');
    }
    
    public function getPageSubTitles($page_id){
        $titles = PageContent::where('content_head_id', $page_id)->where('status', 1)->get();
        return $titles;
    }
}
