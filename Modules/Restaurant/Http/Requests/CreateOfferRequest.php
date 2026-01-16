<?php

namespace Modules\Restaurant\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateOfferRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type' => 'required|string',
            'available_until' => 'required|',
            'status' => 'required',
            'order_by' => 'required',
            'discount_status' => 'required|string',
            'discount' => 'required',
            'all_branches' => 'required',
            'menu_sections' => 'nullable|array',
            'meals' => 'nullable|array',
            'branches' => 'nullable|array',
            'total_order_price' => 'nullable',
            'image' => 'nullable|image',
        ];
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
