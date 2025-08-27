<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class GetCategoryByIdRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'CategoryId' => 'required|integer|min:1'
        ];
    }

    public function messages()
    {
        return [
            'CategoryId.required' => 'Vui lòng chọn danh mục.',
            'CategoryId.integer' => 'Danh mục phải là một số nguyên.',
            'CategoryId.min' => 'Danh mục phải lớn hơn hoặc bằng 1.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
