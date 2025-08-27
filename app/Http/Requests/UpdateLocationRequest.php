<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateLocationRequest extends FormRequest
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
            'LocationId' => 'required|int|exists:mst_location,location_id',
            'LocationName' => 'required|string|max:100',
            'CategoryId' => 'required|int|exists:mst_gmd,gmd_id',
        ];
    }

    public function messages()
    {
        return [
            'LocationId.required' => 'Vui lòng nhập ID vị trí.',
            'LocationId.int' => 'ID vị trí phải là một số nguyên.',
            'LocationId.exists' => 'ID vị trí không tồn tại trong hệ thống.',

            'LocationName.required' => 'Vui lòng nhập tên vị trí.',
            'LocationName.string' => 'Tên vị trí phải là chuỗi ký tự.',
            'LocationName.max' => 'Tên vị trí không được vượt quá 100 ký tự.',

            'CategoryId.required' => 'Vui lòng nhập ID danh mục.',
            'CategoryId.int' => 'ID danh mục phải là một số nguyên.',
            'CategoryId.exists' => 'ID danh mục không tồn tại trong hệ thống.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
