<?php

namespace Modules\Financial\Entities;

use Illuminate\Database\Eloquent\Model;

class ExpenseType extends model
{

    protected $table = 'expense_type';
    protected $fillable = ['name', 'status'];

 
}
