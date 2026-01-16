<?php
namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Form;
use Modules\Admin\Entities\FormQuestion;
use Modules\Admin\Entities\FormQuestionAnswer;
use App\Traits\StoreImageTrait;

class FormQuestionController extends Controller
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
        $questions = FormQuestion::where('form_id',$form->id)->orderBy('order_by')->get();
        return view('admin::form_questions.index',compact('form','questions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        //
        $form = Form::find($request->form_id);
        return view('admin::form_questions.create',compact('form'));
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
            'question_en' => 'required',
            'question_ar' => 'required',
            'status' => 'required',
            'order_by' => 'required',
            'required' => 'required',
            'type_answer' => 'required',
        ]);
        $form = Form::find($request->form_id);
        
        $data = $request->except(['_token','answer_en','answer_ar']);
        $question = new FormQuestion();
        
        $question = $question->create($data);
        
        $answers_en = $request->answer_en;
        $answers_ar = $request->answer_ar;

        if(($request->type_answer == 'choice' || $request->type_answer == 'choice_multi') && $answers_en != null && count($answers_en) > 0){
            foreach($answers_en as $key=>$answer_en){
                if($answer_en != null && $answer_en != '' && isset($answers_ar[$key]) && $answers_ar[$key] != null && $answers_ar[$key] != ''){
                    $newAnswer = new FormQuestionAnswer();
                    $answer_data = [
                        'form_question_id' => $question->id,
                        'answer_en' => $answer_en,
                        'answer_ar' => $answers_ar[$key],
                    ];
                    
                    $newAnswer->create($answer_data);
                }
            }
        }
        $url = '?form_id='.$form->id;
        return redirect('admin/FormQuestion'.$url);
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
    public function edit(Request $request,$id)
    {
        //
        $question = FormQuestion::find($id);
        $form = Form::find($request->form_id);
        
        return view('admin::form_questions.edit',compact('form','question'));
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
        //dd($request->all());
        $question = FormQuestion::find($id);
        $form = Form::find($request->form_id);
        $data = $request->except(['_token','answer_en','answer_ar','old_answer_en','old_answer_ar','old_answer_ids']);
        
        $question->update($data);
        
        $answers_en = $request->answer_en;
        $answers_ar = $request->answer_ar;

        if(($request->type_answer == 'choice' || $request->type_answer == 'choice_multi') && $answers_en != null && count($answers_en) > 0){
            foreach($answers_en as $key=>$answer_en){
                if($answer_en != null && $answer_en != '' && isset($answers_ar[$key]) && $answers_ar[$key] != null && $answers_ar[$key] != ''){
                    $newAnswer = new FormQuestionAnswer();
                    $answer_data = [
                        'form_question_id' => $question->id,
                        'answer_en' => $answer_en,
                        'answer_ar' => $answers_ar[$key],
                    ];
                    
                    $newAnswer->create($answer_data);
                }
            }
        }
        
        $old_answers_en = $request->old_answer_en;
        $old_answers_ar = $request->old_answer_ar;
        $old_answer_ids = $request->old_answer_ids;
        
        if(($request->type_answer == 'choice' || $request->type_answer == 'choice_multi') && $old_answers_en != null && count($old_answers_en) > 0 && $old_answer_ids != null && count($old_answer_ids) > 0){
            foreach($old_answers_en as $key=>$old_answer_en){
                if($old_answer_en != null && $old_answer_en != '' && isset($old_answers_ar[$key]) && $old_answers_ar[$key] != null && $old_answers_ar[$key] != ''){
                    $newAnswer = FormQuestionAnswer::find($old_answer_ids[$key]);
                    $answer_data = [
                        'form_question_id' => $question->id,
                        'answer_en' => $old_answer_en,
                        'answer_ar' => $old_answers_ar[$key],
                    ];
                    
                    $newAnswer->update($answer_data);
                }
            }
        }
        
        $url = '?form_id='.$form->id;
        return redirect('admin/FormQuestion'.$url);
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
            $m = FormQuestion::findOrFail($id);
            $m->delete();
        }
    }
    
    public function delete_answer(Request $request)
    {
        $m = FormQuestionAnswer::findOrFail($request->answer_id);
        //$this->verifyAndDeleteFile($m->image,'uploads/answers/images');
        $m->delete();
    }
}
