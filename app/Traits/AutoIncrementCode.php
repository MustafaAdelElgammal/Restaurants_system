<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

trait AutoIncrementCode
{
    protected static function bootAutoIncrementCode()
    {
        static::creating(function ($model) {
            $table = $model->getTable();
        
            // Get the maximum numeric value of the `code` column
            $maxCode = DB::table($table)
                ->selectRaw("CAST(`code` AS UNSIGNED) as max_code")
                ->orderByDesc('max_code')
                ->value('max_code') ?? 0;
        
            // Increment the max code
            $model->code = $maxCode + 1;
        });

    }
}
