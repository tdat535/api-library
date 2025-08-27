<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreMemberRequest extends FormRequest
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
            'MemberId' => 'required|string|min:1|max:20|unique:member,member_id',
            'MemberName' => 'required|string|min:1|max:100',
            'Gender' => 'required|integer|min:0|max:1',
            'Class' => 'nullable|string|max:255',
            'BirthDate' => 'required|date|date_format:Y-m-d',
            'MemberAddress' => 'nullable|max:200',
            'MemberEmail' => 'nullable|email|max:100|unique:member,member_email',
            'MemberPhone' => 'required|string|min:10|max:12|unique:member,member_phone',
        ];
    }

    public function messages()
    {
        return [
            'MemberId.required' => 'Vui lòng nhập ID thành viên.',
            'MemberId.string' => 'ID thành viên phải là chuỗi ký tự.',
            'MemberId.min' => 'ID thành viên phải có ít nhất 1 ký tự.',
            'MemberId.max' => 'ID thành viên không được vượt quá 20 ký tự.',
            'MemberId.unique' => 'ID thành viên đã tồn tại. Vui lòng nhập ID khác.',

            'MemberName.required' => 'Vui lòng nhập tên thành viên.',
            'MemberName.string' => 'Tên thành viên phải là chuỗi ký tự.',
            'MemberName.min' => 'Tên thành viên phải có ít nhất 1 ký tự.',
            'MemberName.max' => 'Tên thành viên không được vượt quá 100 ký tự.',

            'Gender.required' => 'Vui lòng chọn giới tính.',
            'Gender.integer' => 'Giới tính phải là một số nguyên.',
            'Gender.min' => 'Giới tính không hợp lệ.',
            'Gender.max' => 'Giới tính không hợp lệ.',

            'Class.required' => 'Vui lòng nhập lớp ngành (ví dụ: 17THL).',
            'Class.string' => 'lớp ngành phải là chuỗi ký tự.',
            'Class.max' => 'lớp ngành không được vượt quá 255 ký tự.',

            'BirthDate.required' => 'Vui lòng nhập ngày sinh.',
            'BirthDate.date' => 'Ngày sinh phải là một ngày hợp lệ.',
            'BirthDate.date_format' => 'Ngày sinh phải có định dạng là Năm-Tháng-Ngày.',

            'MemberAddress.nullable' => 'Địa chỉ thành viên có thể để trống.',
            'MemberAddress.max' => 'Địa chỉ thành viên không được vượt quá 200 ký tự.',

            'MemberEmail.nullable' => 'Email thành viên có thể để trống.',
            'MemberEmail.email' => 'Email không hợp lệ.',
            'MemberEmail.max' => 'Email không được vượt quá 100 ký tự.',
            'MemberEmail.unique' => 'Email đã tồn tại. Vui lòng nhập email khác.',

            'MemberPhone.required' => 'Vui lòng nhập số điện thoại.',
            'MemberPhone.string' => 'Số điện thoại phải là chuỗi ký tự.',
            'MemberPhone.min' => 'Số điện thoại phải có ít nhất 10 ký tự.',
            'MemberPhone.max' => 'Số điện thoại không được vượt quá 12 ký tự.',
            'MemberPhone.unique' => 'Số điện thoại đã tồn tại. Vui lòng nhập số khác.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
