<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Entities\Language;

class FooterCategory extends Model
{
    use HasFactory;

    protected $table = 'footer_category';
    protected $fillable = ['title', 'order', 'status', 'lang_id'];

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\ContentCztegoryFactory::new();
    }

    public function contentHeads()
    {
        $lang = app()->getLocale();
        $language = Language::where('code',$lang)->first();

        $content_headers = ContentHead::where('footer_category_id', $this->id)->where('lang_id', $language->id)->where('status', 1)->get();
        return $content_headers;
//        return $this->hasMany(ContentHead::class, 'footer_category_id');
    }

}
