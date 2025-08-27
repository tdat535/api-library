<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterRequest extends FormRequest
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
            'Username' => 'required|string|min:3|max:50|unique:user,username',
            'Realname' => 'required|string|max:100',
            'Password' => 'required|string|min:6|max:64|'
        ];
    }

    public function messages()
    {
        return [
            'Username.required' => 'Vui lòng nhập tên người dùng.',
            'Username.string' => 'Tên người dùng phải là chuỗi ký tự.',
            'Username.min' => 'Tên người dùng phải có ít nhất 3 ký tự.',
            'Username.max' => 'Tên người dùng không được vượt quá 50 ký tự.',
            'Username.unique' => 'Tên người dùng đã tồn tại. Vui lòng chọn tên khác.',

            'Realname.required' => 'Vui lòng nhập tên thật.',
            'Realname.string' => 'Tên thật phải là chuỗi ký tự.',
            'Realname.max' => 'Tên thật không được vượt quá 100 ký tự.',

            'Password.required' => 'Vui lòng nhập mật khẩu.',
            'Password.string' => 'Mật khẩu phải là chuỗi ký tự.',
            'Password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'Password.max' => 'Mật khẩu không được vượt quá 64 ký tự.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
