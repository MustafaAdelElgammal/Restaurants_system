<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Faq extends Model
{
    protected $table = 'faqs';
    
    protected $fillable = [
        'question_en','question_ar','answer_en','answer_ar','status','order_by'
    ];
}