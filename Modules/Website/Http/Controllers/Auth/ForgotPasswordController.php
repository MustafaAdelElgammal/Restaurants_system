<?php

namespace Modules\Website\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use App\Traits\WebsiteTrait;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;
    use WebsiteTrait;
    
    public function showLinkRequestForm(Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        
        return view('website::'.$view_folder_name.'.auth.passwords.email');
    }
    
}
