<?php

namespace Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateSlideshowRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'meal_id' => 'nullable',
            'status' => 'required',
            'order_by' => 'required',
            'lang_code' => 'required',
            'platform' => 'required',
        ];
        
        if(!$this->isMethod('PATCH')){
            $rules['image'] = 'required';
        }
        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
