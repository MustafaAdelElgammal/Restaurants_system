<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Blog;
use Modules\Admin\Entities\BlogCategory;
use Auth;
use App\Traits\StoreImageTrait;

class BlogController extends Controller
{
    
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $blogs = Blog::all();
        return view('admin::blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        $blog_categories = BlogCategory::all();
        return view('admin::blogs.create',compact('blog_categories'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $data = $request->except(['_token','image']);
        $add = new Blog();
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/blogs/source','public/uploads/blogs/resize200','public/uploads/blogs/resize800');
        $add->create($data);
        return redirect()->route('blogs.index');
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
        $blog = Blog::findOrFail($id);
        $blog_categories = BlogCategory::all();
        return view('admin::blogs.edit',compact('blog','blog_categories'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $add = Blog::find($id);
        $data = $request->except(['_token','image']);
        $data['image'] = $this->verifyAndUpdateImage($add->image,$request,"image",'public/uploads/blogs/source','public/uploads/blogs/resize200','public/uploads/blogs/resize800');
        $add->update($data);
        return redirect()->route('blogs.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $country = Blog::findOrFail($id);
        $country->delete();
        return redirect()->back();
    }

}
