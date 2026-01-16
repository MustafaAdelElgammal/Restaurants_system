<?php

namespace Modules\Website\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Traits\WebsiteTrait;
use Auth;
class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */
    use WebsiteTrait;
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
    */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
    */
    public function __construct()
    {
        //dd('ddsa');
        $this->middleware('guest')->except('logout');
    }
    
    public function showLoginForm(Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        
        return view('website::'.$view_folder_name.'.auth.login');
    }
    
    // public function Login(Request $request){
    //      $this->validate($request, [
    //         'email'   => 'required|email',
    //         'password' => 'required|min:6',
            
    //     ]);
        
    //     if (Auth::attempt(['email' => $request->email, 'password' => $request->password,'active' => 1], true)) {
    //             $user = Auth::user();
            
    //         return redirect()->intended('/');
    //     }
    //     return back()->withInput($request->only('email', 'remember'));
    // }
    
}
