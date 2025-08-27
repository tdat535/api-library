<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreLocationRequest extends FormRequest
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
            'CategoryId' => 'required|integer|exists:mst_gmd,gmd_id',
            'LocationName' => 'required|string|max:100'
        ];
    }

    public function messages()
    {
        return [
            'CategoryId.required' => 'Vui lòng nhập ID danh mục.',
            'CategoryId.integer' => 'ID danh mục phải là một số nguyên.',
            'CategoryId.exists' => 'ID danh mục không tồn tại trong hệ thống.',

            'LocationName.required' => 'Vui lòng nhập tên địa điểm.',
            'LocationName.string' => 'Tên địa điểm phải là chuỗi ký tự.',
            'LocationName.max' => 'Tên địa điểm không được vượt quá 100 ký tự.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
