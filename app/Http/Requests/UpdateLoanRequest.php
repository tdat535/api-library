<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateLoanRequest extends FormRequest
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
            'Barcodes' => 'required|array',
            'Barcodes.*' => 'required|string|max:20|exists:loan,item_code',
        ];
    }

    public function messages()
    {
        return [
            'Barcodes.required' => 'Vui lòng nhập Barcode.',
            'Barcodes.array' => 'Barcode phải là một mảng.',

            'Barcodes.*.required' => 'Vui lòng nhập Barcode cho từng mục.',
            'Barcodes.*.string' => 'Barcode phải là chuỗi ký tự.',
            'Barcodes.*.max' => 'Barcode không được vượt quá 20 ký tự.',
            'Barcodes.*.exists' => 'Barcode không tồn tại trong hệ thống.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
