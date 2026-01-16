<?php

namespace Modules\User\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Setting;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\WalletTransactions;
use Modules\Admin\Entities\Area;
use App\Models\User;
use App\Traits\WebsiteTrait;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App;
use Auth;

class WalletController extends Controller
{
    use WebsiteTrait;

    public function __construct()
    {
        $this->middleware('auth');
    }
    public function wallet(Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        $user = Auth::user();
        $user->getBalance();
        
        $WalletTransactions = WalletTransactions::where('user_id',$user->id)->orderBy('id','desc')->get();
        return view('user::'.$view_folder_name.'.user.Wallet',compact('user','WalletTransactions','view_folder_name'));
    }
    
}