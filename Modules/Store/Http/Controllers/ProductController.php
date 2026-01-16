<?php

namespace Modules\Store\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Store\Entities\Product;
use Modules\Admin\Entities\Company;
use Modules\Store\Entities\Brand;
use Modules\Store\Entities\ProductCategory;
use Modules\Store\Entities\ProductSubCategory;
use Modules\Store\Entities\Unit;
use Modules\Store\Entities\Store;
use Modules\Store\Entities\ProductStore;
use App\Traits\StoreImageTrait;
use Illuminate\Support\Facades\File;
use DNS1D;
use Modules\Erp\Entities\AccAccount;

class ProductController extends Controller
{
     use StoreImageTrait;
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware(['permission:show_product|add_product|update_product|delete_product']);

              
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(!auth('admin')->user()->can('show_product')){
            return redirect()->back();
        }
        $products = Product::get(['id','code','name_ar','name_en','type','price']);
        return view('store::products.index',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
         if(!auth('admin')->user()->can('add_product')){
            return redirect()->back();
        }
        $companies = Company::where('status',1)->get();
        $brands = Brand::where('type','product')->where('status',1)->get();
        $units = Unit::where('status',1)->get();
        $stores = Store::where('status',1)->get();
        $product_categories = ProductCategory::where('status',1)->get();
        $product_sub_categories = ProductSubCategory::where('status',1)->get();
        $accounts = [];
        // $accounts = AccAccount::where('last',1)->get();
        return view('store::products.create',compact('accounts','stores','units','companies','brands','product_categories','product_sub_categories'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        // dd($request->all());
        // $last_product = Product::where('type',$request->type)->latest()->first();
       // Default starting number
       $last = 1;

        // Get the largest numeric code for the given type
        $maxCode = Product::where('status',1)->where('type', $request->type)
            ->selectRaw("MAX(CAST(code AS DECIMAL(20,0))) as max_code")
            ->value('max_code');
        
        // Increment only if we found a valid code
        if (!is_null($maxCode) && is_numeric($maxCode)) {
        $last = $maxCode ? (string)($maxCode + 1) : '1';        
            
        }
        $images=[];
        if(isset($request->image)){
            
        foreach($request->image as $image){
        $images[]= $this->UploadImage($image,'products/source');
        }
            
        }
        $input = $request->except(['_token','image','start_quantity','store_ids','price','retail_price','average_purchase_price']);
        $input['price'] = round($request->price,2);
        $input['retail_price'] = round($request->retail_price,2);
        $input['average_purchase_price'] = round($request->average_purchase_price,2);
        $input['image'] = $images;
        $input['code'] = $last;

        $product = Product::create($input);
        if(isset($request->store_ids) && $request->type !='service'){
            foreach($request->store_ids as $index => $value){
                $product_store = new ProductStore();
                $product_store->product_id = $product->id;
                $product_store->store_id = $request->store_ids[$index];
                $product_store->start_quantity = $request->start_quantity[$index];
                $product_store->save();
                
            }
        }
            
            // update current balance
        $product->calculateTotalBalance();
        
       
        
        return redirect()->route('admin.products.index')->with([
            'message' => 'Created successfully',
        ]);

    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('store::products.show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(!auth('admin')->user()->can('update_product')){
            return redirect()->back();
        }
        $product = Product::with('product_stores')->findOrFail($id);
        $companies = Company::where('status',1)->get();
        $brands = Brand::where('type','product')->where('status',1)->get();
        $units = Unit::where('status',1)->get();
        $product_categories = ProductCategory::where('status',1)->get();
        $product_sub_categories = ProductSubCategory::where('status',1)->get();
        $stores = Store::where('status',1)->get();
        // $accounts = AccAccount::where('last',1)->get();
        $accounts = [];
        return view('store::products.edit',compact('accounts','stores','units','product','companies','brands','product_categories','product_sub_categories'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        // dd($request->all());
       
        $product = Product::findOrFail($id);
        // $imagename= $this->verifyAndUpdateImage($product->image,$request,"image",'public/uploads/products/source','public/uploads/products/resize200','public/uploads/products/resize800');
         $images=$product->image;
      if(isset($request->image)){
            
        foreach($request->image as $image){
        $images[]= $this->UploadImage($image,'products/source');
        }
            
        }
        $input = $request->except(['_token','image','start_quantity','store_ids','ids','price','retail_price','average_purchase_price']);
        
        // update current balance
        
         $input['price'] = round($request->price,2);
        $input['retail_price'] = round($request->retail_price,2);
        $input['average_purchase_price'] = round($request->average_purchase_price,2);        
        $input['image'] = $images;
        $product->update($input);
        
        

            $allids=[];
            if(isset($request->store_ids) && $request->type !='service'){
                foreach($request->store_ids as $index => $value){
                    if(isset($request->ids[$index])){
                        $product_store = ProductStore::find($request->ids[$index]);
                    }else{
                        $product_store = new ProductStore();
                    }
                    $product_store->product_id = $product->id;
                    $product_store->store_id = $request->store_ids[$index];
                    $product_store->start_quantity = $request->start_quantity[$index];
                    $product_store->save();
                    $allids[]=$product_store->id;
                }
            }
            
            ProductStore::where('product_id',$id)->whereNotIn('id', $allids)->delete();
    
            $product->calculateTotalBalance();
                  
        return redirect()->route('admin.products.index')->with([
            'message' => 'Updated successfully',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        if(!auth('admin')->user()->can('delete_product')){
            return redirect()->back();
        }
        $product = Product::withCount('st_trans_details')->findOrFail($id);

        if ($product->image && File::exists('uploads/products/source/'. $product->image)){
            unlink('uploads/products/source/'. $product->image);
            unlink('uploads/products/resize200/'. $product->image);
            unlink('uploads/products/resize800/'. $product->image);
        }
        if($product->st_trans_details_count == 0){
            $product->delete();
        }

        return redirect()->route('admin.products.index')->with([
            'message' => 'Deleted successfully',
        ]);
    }
    // public function remove_image(Request $request)
    // {

    //     $product = Product::findOrFail($request->product_id);
    //     if (File::exists('uploads/products/source/'. $product->image[$request->index]) && $product->image[$request->index]){
    //         unlink('uploads/products/source/'. $product->image[$request->index]);
    //         // unlink('uploads/products/resize200/'. $product->image[$request->index]);
    //         // unlink('uploads/products/resize800/'. $product->image[$request->index]);
    //     }
    //     $product->image[$request->index]=null;
    //     $product->save();
    //     return true;
    // }
    public function remove_image(Request $request)
    {
        // Find the product
        $product = Product::findOrFail($request->product_id);
    
        // Ensure the product images are an array (casting to array if necessary)
        $images = (array) $product->image;
    
        // Check if the index is valid and if the image exists
        if (isset($images[$request->index]) && File::exists('uploads/products/source/' . $images[$request->index])) {
            // Delete the original image
            unlink('uploads/products/source/' . $images[$request->index]);
    
            // Optional: Delete resized versions (if applicable)
            // unlink('uploads/products/resize200/' . $images[$request->index]);
            // unlink('uploads/products/resize800/' . $images[$request->index]);
            
            // Remove the image from the array
            unset($images[$request->index]);
    
            // Reassign the modified images array back to the product
            $product->image = array_values($images);  // Ensure the array is re-indexed properly
            $product->save();
    
            return response()->json(['success' => true]);
        }
    
        return response()->json(['success' => false, 'message' => 'Image not found or already removed.']);
    }

    // public function remove_video(Request $request)
    // {

    //     $product = Product::findOrFail($request->product_id);
    //     if (File::exists('uploads/products/source/'. $product->video)){
    //         unlink('uploads/products/source/'. $product->video);
    //     }
    //     $product->video=null;
    //     $product->save();
    //     return true;
    // }
    public function deleteall(Request $request)
    {
        $ids = $request->ids;
        foreach($ids as $id){
            
        $product = Product::withCount('st_trans_details')->find($id);
         if ($product->image && File::exists('uploads/products/source/'. $product->image)){
            unlink('uploads/products/source/'. $product->image);
            unlink('uploads/products/resize200/'. $product->image);
            unlink('uploads/products/resize800/'. $product->image);
        };
        if($product->st_trans_details_count == 0){
            $product->delete();
        
        }
        }
        return response()->json([
            'success' => 'Deleted successfully'
        ]);
    }
    public function publish_or_unpublish(Request $request)
    {
        $ids = $request->ids;
        $array=[];
        foreach($ids as $id){
            $product=Product::findOrFail($id);
            $product->status = !$product->status ? 1 : 0;
            $product->save();
            $array[$id] = $product->status ? 'Active' : 'Inactive';  
            
        }
        return response()->json([
            'array' => $array
        ]);
    }
    public function generateBarcode(Request $request){

        $chars = array(0,1,2,3,4,5,6,7,8,9);
        $label = '';
        $max = count($chars)-1;
        for($i=0;$i<8;$i++){
            $label .= (!($i % 4) && $i ? '-' : '').$chars[rand(0, $max)];
        }
        $barcode = '<img src="data:image/png;base64,' . DNS1D::getBarcodePNG("$label", 'C39+') . '" alt="barcode"   />';
        return response()->json([$barcode,$label]);

    }
    
    public function setProductStoreCurrentBalance(){
          $products = Product::get();
          foreach($products as $product){
              $product->calculateTotalBalance();
          }
           return redirect()->route('admin.products.index')->with([
            'message' => 'Current Balance Set For All Products successfully',
        ]);
    }
    
}
