<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;

class StoreItemRequest extends FormRequest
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
            "Items" => 'required|array',

            "Items.*.Barcode" => 'required|array',
            "Items.*.Barcode.*" => 'required|string|unique:item,item_code|distinct',

            "Items.*.LocationId" => 'required|integer|exists:mst_location,location_id',

            "Items.*.BookId" => 'required|integer|exists:biblio,biblio_id',
        ];
    }

    public function messages()
    {
        return [
            'Items.required' => 'Vui lòng nhập danh sách items.',
            'Items.array' => 'Danh sách items phải là một mảng.',

            'Items.*.Barcode.required' => 'Vui lòng nhập Barcode cho từng item.',
            'Items.*.Barcode.array' => 'Barcode phải là một mảng.',
            'Items.*.Barcode.*.required' => 'Vui lòng nhập Barcode.',
            'Items.*.Barcode.*.string' => 'Barcode phải là chuỗi ký tự.',
            'Items.*.Barcode.*.unique' => 'Barcode đã tồn tại. Vui lòng nhập mã khác.',
            'Items.*.Barcode.*.distinct' => 'Barcode phải là duy nhất.',

            'Items.*.LocationId.required' => 'Vui lòng nhập ID địa điểm.',
            'Items.*.LocationId.integer' => 'ID địa điểm phải là một số nguyên.',
            'Items.*.LocationId.exists' => 'ID địa điểm không tồn tại trong hệ thống.',

            'Items.*.BookId.required' => 'Vui lòng nhập ID sách.',
            'Items.*.BookId.integer' => 'ID sách phải là một số nguyên.',
            'Items.*.BookId.exists' => 'ID sách không tồn tại trong hệ thống.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
