<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreLoanRequest extends FormRequest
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
            'Barcodes' => 'required|array|max:5',
            'Barcodes.*' => 'required|string|max:20|exists:item,item_code|distinct',
            'MemberId' => 'required|string|max:20|exists:member,member_id',
            'DueDate' => 'nullable|date|date_format:Y-m-d|after_or_equal:today',
            'Notes' => 'nullable|string|max:255'
        ];
    }

    public function messages()
    {
        return [
            'Barcodes.required' => 'Vui lòng nhập danh sách Barcode.',
            'Barcodes.array' => 'Danh sách Barcode phải là một mảng.',

            'Barcodes.*.required' => 'Vui lòng nhập Barcode.',
            'Barcodes.*.string' => 'Barcode phải là chuỗi ký tự.',
            'Barcodes.*.max' => 'Barcode không được vượt quá 20 ký tự.',
            'Barcodes.*.exists' => 'Barcode không tồn tại trong hệ thống.',
            'Barcodes.*.distinct' => 'Barcode phải là duy nhất.',

            'MemberId.required' => 'Vui lòng nhập ID thành viên.',
            'MemberId.string' => 'ID thành viên phải là chuỗi ký tự.',
            'MemberId.max' => 'ID thành viên không được vượt quá 20 ký tự.',
            'MemberId.exists' => 'ID thành viên không tồn tại trong hệ thống.',

            'DueDate.nullable' => 'Ngày hết hạn có thể để trống.',
            'DueDate.date' => 'Ngày hết hạn phải là một ngày hợp lệ.',
            'DueDate.date_format' => 'Ngày hết hạn phải có định dạng là Y-m-d.',
            'DueDate.after_or_equal' => 'Ngày hết hạn phải lớn hơn hoặc bằng hôm nay.',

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
