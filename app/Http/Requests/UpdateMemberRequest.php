<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateMemberRequest extends FormRequest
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
            'OldMemberId' => 'required|string|max:20|exists:member,member_id',
            'NewMemberId' => 'required|string|max:20',
            'MemberName' => 'required|string|max:100',
            'Class' => 'required|string|max:255',
            'Gender' => 'required|int|min:0|max:1',
            'BirthDate' => 'required|date|date_format:Y-m-d|before_or_equal:today',
            'MemberAddress' => 'required|string|max:255',
            'MemberTypeId' => 'required|integer|exists:mst_member_type,member_type_id',
            'MemberPhone' => 'required|string|max:12',
            'MemberEmail' => 'required|email|max:100',
        ];
    }

    public function messages()
    {
        return [
            'OldMemberId.required' => 'Vui lòng nhập ID thành viên cũ.',
            'OldMemberId.string' => 'ID thành viên cũ phải là chuỗi ký tự.',
            'OldMemberId.max' => 'ID thành viên cũ không được vượt quá 20 ký tự.',
            'OldMemberId.exists' => 'ID thành viên cũ không tồn tại trong hệ thống.',

            'NewMemberId.required' => 'Vui lòng nhập ID thành viên mới.',
            'NewMemberId.string' => 'ID thành viên mới phải là chuỗi ký tự.',
            'NewMemberId.max' => 'ID thành viên mới không được vượt quá 20 ký tự.',

            'MemberName.required' => 'Vui lòng nhập tên thành viên.',
            'MemberName.string' => 'Tên thành viên phải là chuỗi ký tự.',
            'MemberName.max' => 'Tên thành viên không được vượt quá 100 ký tự.',

            'Class.required' => 'Vui lòng nhập lớp.',
            'Class.string' => 'Lớp phải là chuỗi ký tự.',
            'Class.max' => 'Lớp không được vượt quá 255 ký tự.',

            'Gender.required' => 'Vui lòng chọn giới tính.',
            'Gender.int' => 'Giới tính phải là một số nguyên.',
            'Gender.min' => 'Giới tính phải lớn hơn hoặc bằng 0.',
            'Gender.max' => 'Giới tính phải nhỏ hơn hoặc bằng 1.',

            'BirthDate.required' => 'Vui lòng nhập ngày sinh.',
            'BirthDate.date' => 'Ngày sinh phải là một ngày hợp lệ.',
            'BirthDate.date_format' => 'Ngày sinh phải có định dạng Y-m-d.',
            'BirthDate.before_or_equal' => 'Ngày sinh phải là ngày hôm nay hoặc trước đó.',

            'MemberAddress.required' => 'Vui lòng nhập địa chỉ thành viên.',
            'MemberAddress.string' => 'Địa chỉ thành viên phải là chuỗi ký tự.',
            'MemberAddress.max' => 'Địa chỉ thành viên không được vượt quá 255 ký tự.',

            'MemberTypeId.required' => 'Vui lòng nhập ID loại thành viên.',
            'MemberTypeId.integer' => 'ID loại thành viên phải là một số nguyên.',
            'MemberTypeId.exists' => 'ID loại thành viên không tồn tại trong hệ thống.',

            'MemberPhone.required' => 'Vui lòng nhập số điện thoại thành viên.',
            'MemberPhone.string' => 'Số điện thoại thành viên phải là chuỗi ký tự.',
            'MemberPhone.max' => 'Số điện thoại thành viên không được vượt quá 12 ký tự.',

            'MemberEmail.required' => 'Vui lòng nhập email thành viên.',
            'MemberEmail.email' => 'Email thành viên không hợp lệ.',
            'MemberEmail.max' => 'Email thành viên không được vượt quá 100 ký tự.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
