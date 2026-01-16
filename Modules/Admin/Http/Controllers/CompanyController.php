<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Company;
use Modules\Admin\Entities\Country;
use Illuminate\Support\Facades\File;
use App\Traits\StoreImageTrait;

class CompanyController extends Controller
{
    use StoreImageTrait;
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware(['permission:show_company|add_company|update_company|delete_company']);

              
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if(!auth('admin')->user()->can('show_company')){
            return redirect()->back();
        }
        $companies = Company::all();
        return view('admin::companies.index',compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
         if(!auth('admin')->user()->can('add_company')){
            return redirect()->back();
        }
         $countries=Country::where('status',1)->get();
        return view('admin::companies.create',compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $imagename= $this->verifyAndStoreImage($request,"image",'public/uploads/companies/source','public/uploads/companies/resize200','public/uploads/companies/resize800');
        $input = $request->except(['_token','image']);
        $input['image'] = $imagename;
        $company = Company::create($input);

        return redirect()->route('admin.companies.index')->with([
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
        return view('admin::companies.show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(!auth('admin')->user()->can('update_company')){
            return redirect()->back();
        }
        $company = Company::findOrFail($id);
        $countries=Country::where('status',1)->get();
        return view('admin::companies.edit',compact('company','countries'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $company = Company::findOrFail($id);
        $imagename= $this->verifyAndUpdateImage($company->image,$request,"image",'public/uploads/companies/source','public/uploads/companies/resize200','public/uploads/companies/resize800');
        $input = $request->except(['_token','image']);
        $input['image'] = $imagename;
        $company = $company->update($input);

        return redirect()->route('admin.companies.index')->with([
            'message' => 'Updated successfully',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function remove_image(Request $request)
    {

        $company = Company::findOrFail($request->company_id);
        if (File::exists('uploads/companies/source/'. $company->image)){
            unlink('uploads/companies/source/'. $company->image);
            unlink('uploads/companies/resize200/'. $company->image);
            unlink('uploads/companies/resize800/'. $company->image);
        }
        $company->image=null;
        $company->save();
        return true;
    } 
    public function destroy($id)
    {
        if(!auth('admin')->user()->can('delete_company')){
            return redirect()->back();
        }
        $company = Company::findOrFail($id);
        if (File::exists('uploads/companies/source/'. $company->image)){
            unlink('uploads/companies/source/'. $company->image);
            unlink('uploads/companies/resize200/'. $company->image);
            unlink('uploads/companies/resize800/'. $company->image);
        }
      
        $company->delete();

        return redirect()->route('admin.companies.index')->with([
            'message' => 'Deleted successfully',
        ]);
    }
   
  
    public function deleteall(Request $request)
    {
        $ids = $request->ids;
        Company::whereIn('id',$ids)->delete();
        return response()->json([
            'success' => 'Deleted successfully'
        ]);
    }
}
