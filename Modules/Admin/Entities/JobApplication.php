<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobApplication extends Model
{
    use HasFactory;
    protected $table="job_application";

    protected $fillable = ['name','email','mobile','education_level','job_title_id','application_form','cv_file'];
    

    public function JobTitle(){
        return $this->belongsTo(JobTitle::class, 'job_title_id');
    }
}
