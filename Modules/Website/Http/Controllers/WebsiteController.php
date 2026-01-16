<?php

namespace Modules\Website\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Setting;
use Modules\Admin\Entities\Slideshow;
use Modules\Admin\Entities\Contactus;
use Modules\Admin\Entities\Blog;
use Modules\Admin\Entities\BlogCategory;
use Modules\Admin\Entities\Page;
use Modules\Admin\Entities\Faq;
use Modules\Admin\Entities\JobTitle;
use Modules\Admin\Entities\JobApplication;
use Modules\Admin\Entities\Form;
use Modules\Admin\Entities\FormUser;
use Modules\Admin\Entities\AboutStructure;
use Modules\Admin\Entities\FormQuestion;
use Modules\Admin\Entities\FormUserAnswer;
use Modules\Restaurant\Entities\MenuSection;
use Modules\Restaurant\Entities\Offer;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\Size;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Entities\MealSize;
use Modules\Restaurant\Entities\Bundle;
use Modules\Restaurant\Entities\MealPrice;
use Modules\Restaurant\Entities\Service;
use Modules\Restaurant\Entities\Ad;
use Modules\Restaurant\Entities\ClientReview;
use Modules\Restaurant\Entities\Cart;
use Modules\Restaurant\Entities\CartMeal;
use Modules\Restaurant\Entities\BranchDeliveryPlace;
use Modules\Restaurant\Entities\Booking;

use Modules\Admin\Entities\Testomnial;
use App\Traits\WebsiteTrait;
use Nwidart\Modules\Facades\Module;
use Illuminate\Support\Facades\Validator;
use Modules\Website\Http\Requests\ClientReviewRequest;
use App;
use Cookie;
use Illuminate\Support\Facades\Http;
use Auth;
use App\Traits\StoreImageTrait;
use DB;

class WebsiteController extends Controller
{
    use WebsiteTrait;
    use StoreImageTrait;

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function  booking(Request $request){
        $view_folder_name = $this->getViewFolderName($request);
        return view('website::'.$view_folder_name.'.booking');
    }
    public function  post_booking(Request $request){
        
        $data = $request->except('_token');
        $contact = Booking::create($data);
        session(['msg' => __('home.Order Created Successfully')]);
        
        return redirect()->back();
    }
     
    public function QrMenu(Request $request , $branch_id , $branch_name){
        $view_folder_name = $this->getViewFolderName($request);
        $unavailable = DB::table('unavailable_meals_branches')->where('branch_id', $branch_id)->pluck('meal_id')->toArray();
        
        
        $menus = MenuSection::where('status', 1)->orderBy('order_by')->get();
        
        $meals = Meal::where('status', 1)->orderBy('order_by')->whereIn('meal_type', [3, 2]);

        if (!empty($unavailable)) {
            $meals->whereNotIn('id', $unavailable);
        }
        
         $meals = $meals->with('getMealSizes','getMealPrices')->get()->groupBy('menu_section_id');


        return view('website::'.$view_folder_name.'.Qr',compact('menus','meals'));
        
    } 
    public function client_reviews(Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        $branches = Branch::where('status',1)->get();
        
        return view('website::'.$view_folder_name.'.client_reviews',compact('branches'));
    }
    public function showForm($id,$link,Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        $package = app('package');
        if($package->feedback_status == 0) {
            return redirect('/');
        }
        $form = Form::where('status',1)->with('getQuestions','getQuestions.getAnswers')->findOrFail($id);
        
        return view('website::'.$view_folder_name.'.showForm',compact('form'));
    }
    
    public function postForm(Request $request)
    {
        //dd($request->all());
        $form = Form::findOrFail($request->form_id);
        
        if($request->form_questions != null && count($request->form_questions) > 0){
            $form_user = FormUser::create([
                'form_id' => $form->id,
                'branch_id' => $request->branch_id,
                'visit_date' => $request->visit_date,
                'visit_time' => $request->visit_time,
                'order_id' => $request->order_id,
                'name' => $request->name,
                'phone' => $request->phone,
            ]);
            
            foreach($request->form_questions as $form_question_id){
                $form_user_answer = FormUserAnswer::create([
                    'form_user_id' => $form_user->id,
                    'question_id' => $form_question_id,
                    'answer_text' => ($request->has('form_question_'.$form_question_id))?((is_array($request->get('form_question_'.$form_question_id)))?implode(', ',$request->get('form_question_'.$form_question_id)):$request->get('form_question_'.$form_question_id)):'',
                ]);
            }
        }
        
        return redirect()->back();
    }
    
    public function post_client_reviews(ClientReviewRequest $request)
    {
        try {
            $data = $request->all();
            $client_review = ClientReview::create($data);;
            session(['msg' => __('home.sent_successfully')]);
        }
        catch (\Exception $ex) {
            session(['error_msg' => __('home.error_occured').' '.$ex]);
        }
        
        return redirect()->back();
    }
    
    
    public function hiring(Request $request){
        $view_folder_name = $this->getViewFolderName($request);
        
        $JobTitles = JobTitle::where('status' ,1)->get();

        return view('website::'.$view_folder_name.'.hiring',compact('JobTitles'));
    }
    public function post_hiring(Request $request){
        
        $data = $request->except('_token','application_form','cv_file');
        $data['application_form'] = $this->verifyAndStoreFile($request,"application_form",'public/uploads/JobApplication/pdf');

        $data['cv_file'] = $this->verifyAndStoreFile($request,"cv_file",'public/uploads/JobApplication/pdf');

        $JobApplication = JobApplication::create($data);
        session(['msg' => __('home.your_application_sent_successfully')]);
        return redirect()->back();
        
    }
    
    public function show_page($id,$title_en,Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        $page = Page::findOrFail($id);
        
        return view('website::'.$view_folder_name.'.show_page',compact('page'));
    }
    
    public function about_us(Request $request)
    {
    
        $view_folder_name = $this->getViewFolderName($request);       
        $lang = App::getLocale();

        $home_menus = MenuSection::where('status',1)->where('show_home',1)->orderBy('order_by')->with('getHomeMeals')->get();
        $services = Service::where('status',1)->orderBy('order_by')->get();

        $Testomnials = Testomnial::where('status',1)->orderBy('id','desc')->get();
        $AboutStructures= AboutStructure::get();
        $Bundles= Bundle::where('status',1)->get();
        $sliders = Slideshow::where('status',1)->where('lang_code',$lang)->where('platform','website')->orderBy('order_by')->get();

        return view('website::'.$view_folder_name.'.about_us',compact('Testomnials','home_menus','services','AboutStructures','Bundles','sliders'));
    }
    
    public function contact_us(Request $request)
    {
        $package = app('package');
        if($package->contact_form_status == 0) {
            return redirect('/');
        }
        $view_folder_name = $this->getViewFolderName($request);
        return view('website::'.$view_folder_name.'.contact_us');
    }
    
    public function postContactUs(Request $request)
    {
        $data = $request->except('_token');
        
        $contact = Contactus::create($data);
        session(['msg' => __('home.your_message_sent_successfully')]);
        return redirect()->back();
    }
    
    public function our_branches(Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        $branches = Branch::where('status',1)->get();
        
        return view('website::'.$view_folder_name.'.our_branches',compact('branches'));
    }
    
    public function index(Request $request)
    {
        $this->getCartSummary();
        $view_folder_name = $this->getViewFolderName($request);
        $lang = App::getLocale();
        $now = date('H:i:s');
        $Offers= Offer::where('status',1)->get();
        $AboutStructures= AboutStructure::where('status',1)->orderBy('order_by')->get();
        $Bundles= Bundle::where('status',1)->get();
        $sliders = Slideshow::where('status',1)->where('lang_code',$lang)->where('platform','website')->orderBy('order_by')->get();
        $home_menus = MenuSection::where('status',1)->where('show_home',1)->orderBy('order_by')->with('getHomeMeals')->get();
        
        $best_sales_meals = Meal::where('status',1)->where('best_sales',1)->orderBy('order_by');
        $best_sales_menu_meals = Meal::where('status',1)->where('best_sales',1)->orderBy('order_by')->get()->groupBy('menu_section_id');
        
        $ads = Ad::where('status',1)->where('lang_code',$lang)->where('platform','website')->orderBy('order_by')->get();
        $services = Service::where('status',1)->orderBy('order_by')->get();
        $blogs = Blog::where('status',1)->orderBy('id','desc')->take(3)->with('category')->get();
        $branches = Branch::where('status',1)->where('open_time', '<=', $now)->where('close_time', '>=', $now)->get();
        $branch='';
         
        if(Cookie::get('branch_id') !== null && in_array(Cookie::get('branch_id'),$branches->pluck('id')->toArray())){
            $branch = Branch::find(Cookie::get('branch_id'));
            $checkunavaliablemeal = DB::table('unavailable_meals_branches')->where('branch_id',$branch)->pluck('meal_id');
            $best_sales_meals->whereNotIn('id',$checkunavaliablemeal);

        }
        $best_sales_meals = $best_sales_meals->get();
        //dd($best_sales_meals);

        return view('website::'.$view_folder_name.'.index',compact('AboutStructures','Bundles','services','blogs','sliders','ads','home_menus','best_sales_meals','best_sales_menu_meals'));
    }
    
    public function packages(Request $request){
        $view_folder_name = $this->getViewFolderName($request);
        $Bundles= Bundle::where('status',1)->get();

        return view('website::'.$view_folder_name.'.packages',compact('Bundles'));
    }
    public function blogs(Request $request){
        $view_folder_name = $this->getViewFolderName($request);
        $blogs = Blog::where('status',1)->orderBy('id','desc')->with('category')->get();
        $recent_blogs = Blog::where('status',1)->orderBy('id','desc')->take(3)->with('category')->get();
        $BlogCategories = BlogCategory::where('status',1)->orderBy('id','desc')->get();
        return view('website::'.$view_folder_name.'.blogs',compact('blogs','recent_blogs','BlogCategories'));
    }
    
    public function category_blogs(Request $request,$id)
    {
        
        $view_folder_name = $this->getViewFolderName($request);
        $this_category = BlogCategory::find($id);
        $blogs = Blog::where('status',1)->where('blog_category_id',$this_category->id)->orderBy('id','desc')->with('category')->get();
        $recent_blogs = Blog::where('status',1)->orderBy('id','desc')->take(3)->with('category')->get();
        $BlogCategories = BlogCategory::where('status',1)->orderBy('id','desc')->get();
        
        
        return view('website::'.$view_folder_name.'.blogs',compact('blogs','recent_blogs','BlogCategories','this_category'));
    }
    public function show_blog($id,$link,Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        $blog = Blog::where('id',$id)->where('link',$link)->first();
        $recent_blogs = Blog::where('status',1)->orderBy('id','desc')->take(3)->with('category')->get();
        $BlogCategories = BlogCategory::where('status',1)->orderBy('id','desc')->get();
        
        return view('website::'.$view_folder_name.'.show_blog',compact('blog','BlogCategories','recent_blogs'));
    }
    public function faqs(Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
         $faqs = Faq::where('status',1)->get();
        
        return view('website::'.$view_folder_name.'.faqs',compact('faqs'));
    }
    
    public function checkLocation(Request $request)
    { 
        $rules = array(
            'lat' => 'required',
            'lng' => 'required',
        );
        $validator = Validator::make($request->all(), $rules);
    
        $lat = $request->input('lat');
        $lng = $request->input('lng');
        session([
            'user_lat' => $lat,
            'user_lng' => $lng,
        ]);
        $area = \DB::table('areas')->select('id','branch_id','name_en','delivery_cost','name_ar')->where('status',1)->whereRaw('ST_Contains(polygon, ST_GeomFromText(?, 4326))', ["POINT($lng $lat)"])->first();
        // dd($area);
        if($area != null && $area != ''){
            $cart = $this->getCart();
            $branch = Branch::find($area->branch_id);
            $branch->checkBranchAvailability("delivery");
            
            if($branch->availability){
                if($cart != null && $cart != ''){
                
                    $cart->branch_id = $branch->id;
                    // $cart->pickup_status = 0;
                    $cart->order_type = "delivery";
                    $cart->delivery_cost = ($area->delivery_cost != null && $area->delivery_cost != '')?$area->delivery_cost:0;
                    $cart->coupon = null;
                    $cart->free_delivery = 0;
                    $cart->coupon_discount = 0;
                    $cart->coupon_cost = 0;
                    $cart->save();
                    
                    $this->checkCartMeals($cart,$branch);
                }
                
                return response()->json([
                    'status' => true,
                    'message' => 'Success',
                    'data' => $branch,
                    'area' => $area,
                ])->withCookie(cookie('branch_id', $branch->id, 10000))->withCookie(cookie('area_id', $area->id, 10000))->withCookie(cookie('order_type', 'delivery', 10000));
            }else{
                return response()->json([
                    'status' => true,
                    'message' => (((App::getLocale() == 'en')?$branch->title_en:$branch->title_ar).' : '.$branch->availability_msg),
                ]);
            }
        }else{
            return response()->json([
                'status' => true,
                'message' => 'area not found',
            ]);
        }
    }
    
    public function changeBranch(Request $request)
    {
        $cart = $this->getCart();
        $branch = Branch::find($request->branch_id);
        $branch->checkBranchAvailability("pickup");
        
        if($branch->availability){
            if($cart != null && $cart != ''){
                $cart->branch_id = $request->branch_id;
                // $cart->pickup_status = 1;
                $cart->order_type = "pickup";
                $cart->delivery_cost = 0;
                $cart->coupon = null;
                $cart->free_delivery = 0;
                $cart->coupon_discount = 0;
                $cart->coupon_cost = 0;
                $cart->save();
                
                $this->checkCartMeals($cart,$branch);
            }
            return redirect()->back()->withCookies([cookie('branch_id', $request->branch_id, 10000),/*cookie('pickup_status', 1, 10000)*/ cookie('order_type','pickup',10000)]);
        }else{
            session(['error_msg' => (((App::getLocale() == 'en')?$branch->title_en:$branch->title_ar).' : '.$branch->availability_msg)]);
            return redirect()->back();
        }
    }

    public function changeLang($lang,Request $request)
    {
        $langs = ['en', 'ar'];
        if (in_array($lang, $langs)) {
            session(['lang' => $lang]);
            //dd(session()->get('lang'));
            App::setLocale($lang);
            return redirect()->back();
        }
    }
    
    public function menu(Request $request)
    {
        $this->getCartSummary();
        $view_folder_name = $this->getViewFolderName($request);
        
        $unavailable = [];
        $branch = null;
        if(Cookie::has('branch_id') && Cookie::get('branch_id') != null && Cookie::get('branch_id') != '' && Cookie::has('order_type') && Cookie::get('order_type') != null && Cookie::get('order_type') != ''){
            $branch = Branch::find(Cookie::get('branch_id'));
            
            if($branch != null && $branch != ''){
               $unavailable = DB::table('unavailable_meals_branches')->where('branch_id', $branch->id)->pluck('meal_id')->toArray(); 
            }
        }
        
        $menus = MenuSection::where('status', 1)->orderBy('order_by')->get();
        
        $meals = Meal::where('status', 1)->orderBy('order_by');

        if ($request->size_id) {
            $meals->whereHas('getMealSizes', function($sub) use ($request) {
                $sub->where('size_id', $request->size_id);
            });
        }

        // if (Cookie::get('pickup_status') !== null) {
                // $meals->whereIn('meal_type', [Cookie::get('order_type'), 2]);
        if (Cookie::get('order_type') !== null) {
            if(Cookie::get('order_type') == 'delivery' ){
                $meals->whereIn('meal_type', [0, 2]);
            }elseif(Cookie::get('order_type') == 'pickup'){
                $meals->whereIn('meal_type', [1, 2]);
            }else{
                
            }
        } else {
            $meals->where('meal_type', 2);
        }

        if (!empty($unavailable)) {
            $meals->whereNotIn('id', $unavailable);
        }
        
        $meals = $meals->with('getMealSizes','getMealPrices')->get()->groupBy('menu_section_id');

        $MealSize = Size::where('status',1)->orderBy('order_by')->get();

        return view('website::'.$view_folder_name.'.menu',compact('menus','MealSize','meals'));
    }
    
    public function show_meal($meal_id,Request $request)                    
    {
        $this->getCartSummary();
        $view_folder_name = $this->getViewFolderName($request);
        $meal = Meal::with('getMealSizes','getMealPrices','getMealChoices')->findOrFail($meal_id);
        $now = date('H:i:s');
        $branches = Branch::where('status',1)->where('open_time', '<=', $now)->where('close_time', '>=', $now)->get();
        $related_meals_id = DB::table('meal_related')->where('meal_id',$meal_id)->where('relation_type',2)->pluck('related_meal_id'); 
        $best_sales_meals = Meal::where('status',1)->whereIn('id',$related_meals_id);
        // if(Cookie::get('pickup_status') !== null){
        //     $best_sales_meals->whereIn('meal_type',[Cookie::get('pickup_status'), 2]);
        if(Cookie::get('order_status') !== null){
            if(Cookie::get('order_type') == 'delivery' ){
                
                $best_sales_meals->whereIn('meal_type', [0, 2]);
            }elseif(Cookie::get('order_type') == 'pickup'){
                $best_sales_meals->whereIn('meal_type', [1, 2]);
                
            }else{
                
            }
        }else{
            $best_sales_meals->where('meal_type',2);
        }
        $best_sales_meals = $best_sales_meals->orderBy('order_by')->get();
        $branch = '';
        if(Cookie::get('branch_id') !== null && in_array(Cookie::get('branch_id'),$branches->pluck('id')->toArray())){
            $branch = Branch::find(Cookie::get('branch_id'));
        }
        // dd($meal->meal_price);
        return view('website::'.$view_folder_name.'.show_meal',compact('meal','best_sales_meals'));
    }
    
    public function getMealDetails(Request $request)
    {
        $this->getCartSummary();
        $view_folder_name = $this->getViewFolderName($request);
        
        $meal = Meal::with('getMealSizes','getMealPrices','getMealChoices')->findOrFail($request->meal_id);
        $html = view('website::'.$view_folder_name.'.meal_details',compact('meal'))->render();
        return response()->json(['html' => $html]);
    }
    
}
