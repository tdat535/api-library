<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreCategoryRequest extends FormRequest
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
            'CategoryCode' => 'required|string|max:3|unique:mst_gmd,gmd_code',
            'CategoryName' => 'required|string|max:30',
        ];
    }

    public function messages()
    {
        return [
            'CategoryCode.required' => 'Vui lòng nhập mã danh mục.',
            'CategoryCode.string' => 'Mã danh mục phải là chuỗi ký tự.',
            'CategoryCode.max' => 'Mã danh mục không được vượt quá 3 ký tự.',
            'CategoryCode.unique' => 'Mã danh mục đã tồn tại. Vui lòng nhập mã khác.',

            'CategoryName.required' => 'Vui lòng nhập tên danh mục.',
            'CategoryName.string' => 'Tên danh mục phải là chuỗi ký tự.',
            'CategoryName.max' => 'Tên danh mục không được vượt quá 30 ký tự.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
