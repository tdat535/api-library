<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateItemRequest extends FormRequest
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
            'OldBarcode' => 'required|string|max:20|exists:item,item_code',
            'NewBarcode' => 'required|string|max:20',
            'BiblioId' => 'required|integer|exists:biblio,biblio_id',
            'Notes' => 'nullable|string|max:255'
        ];
    }

    public function messages()
    {
        return [
            'OldBarcode.required' => 'Vui lòng nhập Barcode cũ.',
            'OldBarcode.string' => 'Barcode cũ phải là chuỗi ký tự.',
            'OldBarcode.max' => 'Barcode cũ không được vượt quá 20 ký tự.',
            'OldBarcode.exists' => 'Barcode cũ không tồn tại trong hệ thống.',

            'NewBarcode.required' => 'Vui lòng nhập Barcode mới.',
            'NewBarcode.string' => 'Barcode mới phải là chuỗi ký tự.',
            'NewBarcode.max' => 'Barcode mới không được vượt quá 20 ký tự.',

            'BiblioId.required' => 'Vui lòng nhập ID tài liệu.',
            'BiblioId.integer' => 'ID tài liệu phải là một số nguyên.',
            'BiblioId.exists' => 'ID tài liệu không tồn tại trong hệ thống.',

            'Notes.nullable' => 'Ghi chú có thể để trống.',
            'Notes.string' => 'Ghi chú phải là chuỗi ký tự.',
            'Notes.max' => 'Ghi chú không được vượt quá 255 ký tự.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
