<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class LockItemRequest extends FormRequest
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
            'Barcode' => 'required|string|max:20|exists:item,item_code'
        ];
    }

    public function messages()
    {
        return [
            'Barcode.required' => 'Vui lòng nhập Barcode.',
            'Barcode.string' => 'Barcode phải là chuỗi ký tự.',
            'Barcode.max' => 'Barcode không được vượt quá 20 ký tự.',
            'Barcode.exists' => 'Barcode không tồn tại trong hệ thống.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
