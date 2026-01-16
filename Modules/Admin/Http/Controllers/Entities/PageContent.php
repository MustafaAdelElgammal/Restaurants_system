<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PageContent extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'text', 'status', 'content_head_id', 'order', 'page_link'];
    protected $table = 'content_faqs';

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\ContentFaqsFactory::new();
    }

    public function contentHead()
    {
        return $this->belongsTo(ContentHead::class, 'content_head_id');
    }
}
