<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Form;
use Modules\Admin\Entities\FormQuestion;
use Modules\Admin\Entities\FormQuestionAnswer;
use Modules\Admin\Entities\FormUser;
use Modules\Admin\Entities\FormUserAnswer;
use App\Traits\StoreImageTrait;

class FormUserAnswerController extends Controller
{

    use StoreImageTrait;
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //
        $form = Form::find($request->form_id);
        $FormUsers = FormUser::where('form_id',$form->id)->get();
        // $questions = FormQuestion::where('form_id',$form->id)->orderBy('order_by')->get();
        // $users_answers = FormUserAnswer::join('form_users','form_users.id','=','form_user_answers.form_user_id')
        //                     ->where('form_users.form_id',$form->id)->select('form_user_answers.*')->get()->groupBy('form_user_id');
                            
        return view('admin::form_users_answers.index',compact('form','FormUsers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        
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
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$id)
    {
         $FormUser = FormUser::find($id);
        $form = Form::find($FormUser->form_id);
        $questions = FormQuestion::where('form_id',$FormUser->form_id)->orderBy('order_by')->get();
        $users_answers = FormUserAnswer::join('form_users','form_users.id','=','form_user_answers.form_user_id')
                            ->where('form_users.id',$FormUser->id)->select('form_user_answers.*')->get()->groupBy('form_user_id');
        
        
        return view('admin::form_users_answers.show',compact('form','FormUser','questions','users_answers'));
        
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
            //$data['image'] = $this->verifyAndDeleteImage($m->image,'uploads/forums_categories/source','uploads/forums_categories/resize200','uploads/forums_categories/resize800');
            $m->delete();
        }
    }
}
