<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobTitle extends Model
{
    use HasFactory;
    protected $table="job_title";
    protected $fillable = ['name_en', 'name_ar', 'status'];
    

    public function JobApplication(){
        return $this->HasMany(JobApplication::class, 'job_title_id');
    }
}
