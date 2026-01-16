<?php


namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Form;
use App\Traits\StoreImageTrait;

class FormController extends Controller
{

    use StoreImageTrait;
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $forms = Form::orderBy('id','desc')->get();
        $package = app('package');
        if($package->feedback_status == 0){
            return redirect()->back();
        }
        return view('admin::forms.index',compact('forms'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $package = app('package');
        if($package->feedback_status == 0){
            return redirect()->back();
        }
        $forms = Form::select('id','title_en','title_ar')->get();
        return view('admin::forms.create',compact('forms'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $errors = $request->validate([
            'title_en' => 'required',
            'title_ar' => 'required',
            'status' => 'required',
            'image' => 'nullable',
            'text_en' => 'nullable',
            'text_ar' => 'nullable',
            'youtube_link' => 'nullable',
            'meta_keywords' => 'nullable',
            'meta_description' => 'nullable',
            'link' => 'required',
        ]);
        $data = $request->except(['_token','image','youtube_link']);
        
        $link = str_replace(" ","-",$request->title_en);
        // $data['link'] = str_replace("/","-",$link);
        
        $youtube_link = str_replace('watch?v=','embed/',$request->youtube_link);
        $data['youtube_link'] = str_replace('youtu.be','youtube.com/embed/',$youtube_link);
        
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/forms/source','public/uploads/forms/resize200','public/uploads/forms/resize800');
        $form = new Form();
        $form->create($data);
        
        return redirect()->route('Forms.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $package = app('package');
        if($package->feedback_status == 0){
            return redirect()->back();
        }
        $form = Form::find($id);
        return view('admin::forms.edit',compact('form'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $errors = $request->validate([
            'title_en' => 'required',
            'title_ar' => 'required',
            'status' => 'required',
            'image' => 'nullable',
            'text_en' => 'nullable',
            'text_ar' => 'nullable',
            'youtube_link' => 'nullable',
            'meta_keywords' => 'nullable',
            'meta_description' => 'nullable',
            'link' => 'required',
        ]);
        $form = Form::find($id);
        
        $data = $request->except(['_token','image']);
        
        $link = str_replace(" ","-",$request->title_en);
        // $data['link'] = str_replace("/","-",$link);
        
        $youtube_link = str_replace('watch?v=','embed/',$request->youtube_link);
        $data['youtube_link'] = str_replace('youtu.be','youtube.com/embed/',$youtube_link);
        
        $data['image'] = $this->verifyAndUpdateImage($form->image,$request,"image",'public/uploads/forms/source','public/uploads/forms/resize200','public/uploads/forms/resize800');
        $form->update($data);
        return redirect()->route('Forms.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($ids)
    {
        //
        $ids = explode(',', $ids);
        if ($ids[0] == 'on') {
            unset($ids[0]);
        }
        foreach ($ids as $id) {
            $m = Form::findOrFail($id);
            $data['image'] = $this->verifyAndDeleteImage($m->image,'public/uploads/forms/source','public/uploads/forms/resize200','public/uploads/forms/resize800');
            $m->delete();
        }
    }
}
