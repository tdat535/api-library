<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class GetLocationByIdRequest extends FormRequest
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
            'LocationId' => 'required|string|max:3'
        ];
    }

    public function messages()
    {
        return [
            'LocationId.required' => 'Vui lòng nhập mã địa điểm.',
            'LocationId.string' => 'Mã địa điểm phải là chuỗi ký tự.',
            'LocationId.max' => 'Mã địa điểm không được vượt quá 3 ký tự.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
