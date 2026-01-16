<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\User;
use App\DataTables\UsersDataTable;
use Hash;
use DB;
use Image;
use Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(UsersDataTable $dataTable)
    {
        if(Auth::guard('admin')->user()->can('users_show')){
            $users = User::all();
            return $dataTable->render('admin::users.index');
        }else{
            return view('errors.401');
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        if(Auth::guard('admin')->user()->can('users_create')){
            return view('admin::users.create');
        }else{
            return view('errors.401');
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $data = $request->except(['_token','password']);
        $user = new User;
        $data['password'] = Hash::make($request->password);
        $user -> create($data);
        return redirect() -> route('users.index');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(Auth::guard('admin')->user()->can('users_edit')){
            $user = User::findOrFail($id);
            return view('admin::users.edit',  compact('user'));
        }else{
            return view('errors.401');
        }
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $data = $request->except(['_token','password']);
        if($request -> password != null && $request -> password != ''){
            $data['password'] = Hash::make($request->password);
        }
        $user = User::findOrFail($id);
        $user -> update($data);

        return redirect() -> route('users.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user -> delete();
        return redirect()->back();
    }
}
