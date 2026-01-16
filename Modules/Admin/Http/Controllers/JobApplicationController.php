<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\JobApplication;
use Auth;

class JobApplicationController extends Controller
{
    
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    
    
    public function index()
    {
        $JobApplications = JobApplication::all();
        return view('admin::JobApplication.index', compact('JobApplications'));
    }


    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        $JobApplication = JobApplication::find($id);
        return view('admin::JobApplication.show', compact('JobApplication'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    
}
