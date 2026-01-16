<?php

namespace Modules\Restaurant\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Restaurant\Entities\ClientReview;
use Auth;

class ClientReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(Auth::guard('admin')->user()->can('clients_reviews_show')){
            $clients_reviews = ClientReview::orderBy('id','desc')->get();
            
            return view('restaurant::clients_reviews.index',compact('clients_reviews'));
        }else{
            return view('errors.401');
        }
    }
    
    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        if(Auth::guard('admin')->user()->can('clients_reviews_show')){
            $client_review = ClientReview::findOrFail($id);
            return view('restaurant::clients_reviews.show',compact('client_review'));
        }else{
            return view('errors.401');
        }
    }
}
