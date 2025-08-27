<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class GetMemberByIdRequest extends FormRequest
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
            'MemberId' => 'required|string|max:20'
        ];
    }

    public function messages()
    {
        return [
            'MemberId.required' => 'Vui lòng nhập ID thành viên.',
            'MemberId.string' => 'ID thành viên phải là chuỗi ký tự.',
            'MemberId.max' => 'ID thành viên không được vượt quá 20 ký tự.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
