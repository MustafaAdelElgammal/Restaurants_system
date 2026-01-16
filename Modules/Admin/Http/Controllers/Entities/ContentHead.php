<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContentHead extends Model
{
    use HasFactory;

    protected $fillable = ['footer_category_id', 'title', 'text', 'status', 'lang_id', 'head_key'];
    protected $table = 'content_head';

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\ContentHeadFactory::new();
    }

    public function language()
    {
        return $this->belongsTo(Language::class, 'lang_id');
    }

    public function footerCategory()
    {
        return $this->belongsTo(FooterCategory::class, 'footer_category_id');
    }
}
